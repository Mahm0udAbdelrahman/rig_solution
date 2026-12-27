<?php

namespace App\Support;

/**
 * Order codes by their serial as a number.
 *
 * Serials are padded to three digits and grow after 999, so as text 026-999 ranks above 026-1000.
 */
class CodeOrder
{
    /** ORDER BY of codes like 026-1000 or INV-026-1000. The default direction is the DataTables placeholder. */
    public static function sql(string $column, string $direction = '$1'): string
    {
        $direction = self::direction($direction);
        $serial = "SUBSTRING_INDEX({$column}, '-', -1)";

        return "LEFT({$column}, CHAR_LENGTH({$column}) - CHAR_LENGTH({$serial})) {$direction}, "
            . "CAST({$serial} AS UNSIGNED) {$direction}, {$column} {$direction}";
    }

    /** ORDER BY of report numbers inside a JCF, like 001 or 1000. */
    public static function reportNumberSql(string $expression, string $direction): string
    {
        $direction = self::direction($direction);

        return "CAST({$expression} AS UNSIGNED) {$direction}, {$expression} {$direction}";
    }

    private static function direction(string $direction): string
    {
        if ($direction === '$1') {
            return $direction;
        }

        return strtolower($direction) === 'asc' ? 'asc' : 'desc';
    }
}
