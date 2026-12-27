<?php

namespace App\Support;

/** Numbers of the work flow documents, like INV-026-001: prefix, year, serial. */
class DocumentCode
{
    /**
     * Next code of the current year, e.g. INV-026-999 and then INV-026-1000.
     *
     * The highest serial is taken as a number; as text 999 stays above 1000 and 1000 would be given out again.
     *
     * @param \Illuminate\Database\Eloquent\Builder $documents the documents that share one numbering
     */
    public static function next($documents, string $prefix): string
    {
        $prefix .= substr(now()->format('Y'), 1) . '-';

        $max = (int) $documents->where('code', 'like', $prefix . '%')
            ->selectRaw('MAX(CAST(SUBSTRING(code, ?) AS UNSIGNED)) as max_no', [strlen($prefix) + 1])
            ->value('max_no');

        return $prefix . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
