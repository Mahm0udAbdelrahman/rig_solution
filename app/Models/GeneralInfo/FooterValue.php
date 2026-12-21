<?php

namespace App\Models\GeneralInfo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_no',
        'issue_no',
        'issue_date',
        'revision_no',
        'revision_date',
    ];

    /**
     * One-line ISO footer of a document ("Form # RSE-GF-01 - ISSUE 05 / Nov 2021 - REV 01 / Dec 2026") from its row in
     * General Info > Footer Values, or $fallback when the document has no row.
     */
    public static function isoLine(string $relatedClass, string $fallback = ''): string
    {
        $row = static::query()->where('related_inspection', $relatedClass)->first();
        if (!$row || trim((string) $row->form_no) === '') {
            return $fallback;
        }

        $line = 'Form # ' . trim((string) $row->form_no);
        if (trim((string) $row->issue_no) !== '') {
            $line .= ' - ISSUE ' . trim((string) $row->issue_no);
            if (trim((string) $row->issue_date) !== '') {
                $line .= ' / ' . trim((string) $row->issue_date);
            }
        }
        if (trim((string) $row->revision_no) !== '') {
            $line .= ' - REV ' . trim((string) $row->revision_no);
            if (trim((string) $row->revision_date) !== '') {
                $line .= ' / ' . trim((string) $row->revision_date);
            }
        }

        return $line;
    }
}
