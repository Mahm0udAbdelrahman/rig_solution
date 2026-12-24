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
     * Footer of a document from its row in General Info > Footer Values, or the given form when the document has no row.
     */
    public static function forDocument(string $relatedClass, string $formNo, string $issueNo, string $issueDate): self
    {
        $row = static::query()->where('related_inspection', $relatedClass)->first();
        if ($row && trim((string) $row->form_no) !== '') {
            return $row;
        }

        return new static(['form_no' => $formNo, 'issue_no' => $issueNo, 'issue_date' => $issueDate]);
    }
}
