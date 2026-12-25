<?php

namespace App\Models\WorkFlow;

use App\Support\QuotationContent;
use Illuminate\Database\Eloquent\Model;

/** Standard services and terms a new quotation starts with, one row per kind once they were edited in General Info. */
class QuotationTemplate extends Model
{
    protected $fillable = ['kind', 'items', 'terms', 'payments', 'user_id'];

    /** @return array{items: array, terms: array, payments: array} */
    public static function content(string $kind): array
    {
        $saved = static::query()->where('kind', $kind)->first();
        if ($saved) {
            return [
                'items' => QuotationContent::decode($saved->items),
                'terms' => QuotationContent::decode($saved->terms),
                'payments' => QuotationContent::decode($saved->payments),
            ];
        }

        // the client's own form (QP-2026-12-03 REV 00)
        $form = json_decode((string) file_get_contents(resource_path('data/quotation_templates.json')), true);

        return array_map([QuotationContent::class, 'decode'], $form[$kind] ?? ['items' => [], 'terms' => [], 'payments' => []]);
    }

    public static function allContent(): array
    {
        $content = [];
        foreach (array_keys(QuotationContent::KINDS) as $kind) {
            $content[$kind] = self::content($kind);
        }

        return $content;
    }
}
