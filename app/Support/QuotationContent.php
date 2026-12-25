<?php

namespace App\Support;

/**
 * Rows of a quotation: services, terms and payment terms.
 *
 * They are saved as flat lists, like before (an invoice is made from them). A row that belongs to a table or to a group of
 * terms carries its title in "section", so a table without rows cannot exist.
 */
class QuotationContent
{
    public const KINDS = ['inspection' => 'Inspection', 'calibration' => 'Calibration'];

    public const UNITS = [
        'each', 'hour', 'day', 'end', 'length', 'joint', 'joints', 'joint / body', 'conn. / end', 'rig', 'film', 'group',
        'lump sum', 'ton/day', 'other',
    ];

    private const ITEM = ['icode', 'idesc', 'pquantity', 'price', 'iper', 'pamount'];
    private const TERM = ['conditionname', 'conditiondesc'];
    private const PAYMENT = ['methodname', 'methoddesc'];

    /** @param mixed $rows the rows as an array, or as the JSON the form sends */
    public static function items($rows): array
    {
        $items = [];
        foreach (self::rows($rows, self::ITEM) as $row) {
            if ($row['idesc'] === null && !is_numeric($row['price'])) {
                continue;
            }
            $row['iper'] ??= 'null';
            if ($row['pamount'] === null && is_numeric($row['price']) && is_numeric($row['pquantity'])) {
                $row['pamount'] = number_format($row['price'] * $row['pquantity'], 2, '.', '');
            }
            $items[] = $row;
        }

        return $items;
    }

    public static function terms($rows): array
    {
        return self::withText(self::rows($rows, self::TERM), 'conditiondesc');
    }

    public static function payments($rows): array
    {
        return self::withText(self::rows($rows, self::PAYMENT), 'methoddesc');
    }

    /**
     * Saved rows by table, in their order: [['title' => ..., 'rows' => [...]], ...]
     *
     * @param mixed $rows
     */
    public static function sections($rows, string $defaultTitle = ''): array
    {
        $sections = [];
        foreach (self::decode($rows) as $row) {
            $title = trim((string) ($row['section'] ?? '')) ?: $defaultTitle;
            $last = count($sections) - 1;
            if ($last < 0 || $sections[$last]['title'] !== $title) {
                $sections[] = ['title' => $title, 'rows' => []];
                $last++;
            }
            $sections[$last]['rows'][] = $row;
        }

        return $sections;
    }

    /** @param mixed $rows */
    public static function decode($rows): array
    {
        $rows = is_string($rows) ? json_decode($rows, true) : $rows;

        $rows = is_array($rows) ? array_values(array_filter($rows, 'is_array')) : [];

        return array_map([self::class, 'tickBoxes'], $rows);
    }

    /** The Excel wrote the tick boxes of the client's technical requirements as the letter "o" in a symbol font. */
    private static function tickBoxes(array $row): array
    {
        if (isset($row['conditiondesc'], $row['section']) && str_contains((string) $row['section'], 'Technical Specification')) {
            // the dots after "Other:" are shortened to stay on the line of the options
            $row['conditiondesc'] = preg_replace(
                ['/(\s)o ?(?=\p{Lu})/u', '/[.…]{41,}/u'],
                ['$1     ☐ ', str_repeat('.', 40)],
                (string) $row['conditiondesc']
            );
        }

        return $row;
    }

    private static function rows($rows, array $keys): array
    {
        return array_map(function (array $row) use ($keys): array {
            $clean = [];
            foreach ($keys as $key) {
                $clean[$key] = self::text($row[$key] ?? null);
            }
            $section = self::text($row['section'] ?? null);

            return $section === null ? $clean : $clean + ['section' => $section];
        }, self::decode($rows));
    }

    /** Same text as a posted form field: trimmed, CRLF line ends, null when empty. */
    private static function text($value): ?string
    {
        if (!is_scalar($value)) {
            return null;
        }
        $value = trim(preg_replace('/\r\n|\r|\n/', "\r\n", (string) $value));

        return $value === '' ? null : $value;
    }

    private static function withText(array $rows, string $key): array
    {
        return array_values(array_filter($rows, fn (array $row): bool => $row[$key] !== null));
    }
}
