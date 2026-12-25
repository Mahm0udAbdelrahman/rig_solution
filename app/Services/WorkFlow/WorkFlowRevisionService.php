<?php

namespace App\Services\WorkFlow;

use App\Models\User;
use App\Models\WorkFlow\FileManager;
use App\Models\WorkFlow\WorkFlowRevision;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Revisions of Quotation, Packing Slip, Service Ticket and Invoice.
 *
 * Like the inspection reports, a document is corrected freely until it is issued (approved, or its PDF uploaded). An edit
 * after that keeps the issued version as REV n, with its PDF, and the document becomes REV n+1: it needs a new PDF and,
 * for a quotation, a new approval.
 */
class WorkFlowRevisionService
{
    /** Columns that are not part of what the document says. */
    private const IGNORED_COLUMNS = ['updated_at', 'sync', 'updated', 'user_id_approved', 'user_id_edit'];

    /**
     * Runs $edit (which updates the document's row) and keeps the version before it when the document was issued.
     */
    public function update(Model $document, string $folder, ?int $editorId, callable $edit): bool
    {
        $archivedNo = null;

        DB::transaction(function () use ($document, $folder, $editorId, $edit, &$archivedNo) {
            $class = get_class($document);
            $before = $class::query()->lockForUpdate()->findOrFail($document->getKey());
            $wasApproved = !empty($before->getAttributes()['user_id_approved']);
            $issued = $wasApproved || Storage::disk('public')->exists($this->pdfPath($folder, (string) $before->code));

            $edit();

            $after = $class::query()->findOrFail($document->getKey());
            if (!$issued || !$this->contentChanged($before, $after)) {
                return;
            }

            $archivedNo = $this->currentNumber($before);
            WorkFlowRevision::query()->create([
                'document_type' => $class,
                'document_id' => $before->getKey(),
                'revision_no' => $archivedNo,
                'snapshot' => $before->getAttributes(),
                'replaced_by' => $editorId,
            ]);

            if ($wasApproved) {
                $class::query()->whereKey($before->getKey())->update(['user_id_approved' => null]);
            }
        });

        if ($archivedNo !== null) {
            $this->archivePdf($folder, (string) $document->code, $archivedNo);
        }
        $document->refresh();

        return $archivedNo !== null;
    }

    /** REV number of the document as it is now (1 when it was never revised). */
    public function currentNumber(Model $document): int
    {
        return ((int) $this->query($document)->max('revision_no')) + 1;
    }

    /**
     * What the show page needs for the version asked for with ?rev=n (the latest one by default).
     */
    public function forShow(Model $document, string $showRoute, string $folder, $requestedRev = null): array
    {
        $archived = $this->query($document)->with('replacedBy.employee')->orderBy('revision_no')->get();
        $currentNo = $archived->count() > 0 ? ((int) $archived->max('revision_no')) + 1 : 1;
        $rev = is_numeric($requestedRev) ? (int) $requestedRev : $currentNo;
        $shown = $rev === $currentNo ? null : $archived->firstWhere('revision_no', $rev);
        abort_if($rev !== $currentNo && !$shown, 404);

        $versions = $this->versions($document, $archived, $currentNo, $showRoute);
        $isArchived = $shown !== null;
        $model = $isArchived ? $document->newInstance([], true)->setRawAttributes($shown->snapshot, true) : $document;
        $label = '';
        if ($archived->isNotEmpty()) {
            $version = $versions->firstWhere('number', $rev);
            $label = ' - REV' . $rev . ($version && $version['edit_at'] !== '' ? ' / ' . $version['edit_at'] : '');
        }

        return [
            'document' => $model,
            'is_archived' => $isArchived,
            'number' => $rev,
            'revision_label' => $label,
            'versions' => $versions->all(),
            'file_name' => $isArchived ? $this->archivedCode((string) $document->code, $rev) : (string) $document->code,
        ];
    }

    /** Removes the kept versions (and their PDFs) of a document that was deleted. */
    public function forget(Model $document, string $folder): void
    {
        foreach ($this->query($document)->pluck('revision_no') as $number) {
            $path = $this->pdfPath($folder, $this->archivedCode((string) $document->code, (int) $number));
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                FileManager::query()->where('disk', 'public')->where('path', $path)->delete();
            }
        }
        $this->query($document)->delete();
    }

    private function query(Model $document)
    {
        return WorkFlowRevision::query()
            ->where('document_type', get_class($document))
            ->where('document_id', $document->getKey());
    }

    private function versions(Model $document, Collection $archived, int $currentNo, string $showRoute): Collection
    {
        // REV1 is by the document's creator; every later REV is by the user who replaced the one before it
        $creator = optional(optional(User::with('employee')->find($document->user_id))->employee)->name;
        $first = $archived->first();
        $issuedAt = $first ? ($first->snapshot['created_at'] ?? null) : $document->created_at;
        $author = $creator;
        $versions = collect();

        for ($number = 1; $number <= $currentNo; $number++) {
            $versions->push([
                'id' => $number,
                'number' => $number,
                'version_label' => 'REV' . $number,
                'route' => $number === $currentNo
                    ? route($showRoute, $document->getKey())
                    : route($showRoute, [$document->getKey(), 'rev' => $number]),
                'edit_at' => $issuedAt ? date('d-m-Y', strtotime((string) $issuedAt)) : '',
                'edit_by' => (string) ($author ?? ''),
            ]);
            $row = $archived->firstWhere('revision_no', $number);
            $issuedAt = optional($row)->created_at;
            $author = optional(optional(optional($row)->replacedBy)->employee)->name;
        }

        return $versions;
    }

    private function contentChanged(Model $before, Model $after): bool
    {
        $content = function (Model $model): array {
            $attributes = array_diff_key($model->getAttributes(), array_flip(self::IGNORED_COLUMNS));
            // the forms send the document date without its time
            if (!empty($attributes['created_at'])) {
                $attributes['created_at'] = substr((string) $attributes['created_at'], 0, 10);
            }

            return array_map(fn ($value) => (string) $value, $attributes);
        };

        return $content($before) !== $content($after);
    }

    private function archivePdf(string $folder, string $code, int $number): void
    {
        $disk = Storage::disk('public');
        $current = $this->pdfPath($folder, $code);
        if (!$disk->exists($current)) {
            return;
        }

        $archived = $this->pdfPath($folder, $this->archivedCode($code, $number));
        if ($disk->exists($archived)) {
            $disk->delete($archived);
        }
        $disk->move($current, $archived);
        FileManager::query()->where('disk', 'public')->where('path', $current)->delete();
        FileManager::upsertPublicFile($archived, now());
    }

    private function archivedCode(string $code, int $number): string
    {
        return $code . '-REV' . $number;
    }

    private function pdfPath(string $folder, string $code): string
    {
        return trim($folder, '/') . '/' . $code . '.pdf';
    }
}
