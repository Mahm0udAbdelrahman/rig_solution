<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Pressure Relief Valve results, calculated like the "Uncertainty" sheet of RS-CAL-P11-F05 Pressure Relief Valve.xlsx:
 *
 * - per row (cracking, reset) 3 readings of the reference standard: mean, S.D. (sample), uA = S.D. / √3
 * - uB1 = expanded uncertainty U of the reference certificate, converted from its unit to the UUC unit (sheet E17)
 * - drift of the standard = (old max error - new max error) / (old date - new date) × 365.25 (sheet H33) and
 *   uB3 = drift / √3 — as on the sheet the drift is used in the unit of the reference certificate, not converted
 * - uc = √(uA² + uB1² + uB3²) and U = 2 uc, both rounded to 5 decimals
 * - deviation = mean - set pressure (C - S / R - S)
 * - status: cracking passes within ±3 % of the set pressure, reset passes from 75 % of the set pressure up to it
 */
class ReliefValveCalibration
{
    /** 1 Bar = factor × unit (sheet "Units & Their Conversion factors to Bar"; kPa corrected to 100) */
    public const BAR_FACTORS = [
        'Bar' => 1,
        'hPa' => 1000,
        'kPa' => 100,
        'Mpa' => 0.1,
        'psi' => 14.503774,
        'mBar' => 1000,
        'Pa' => 100000,
        'kg/cm2' => 1.01971,
        'mmHg' => 750.06156,
        'inHg' => 29.52998,
        'mmH2O' => 10197.16213,
        'inH2O' => 401.46307866,
    ];

    public const READINGS = 3;

    public static function number($value): ?float
    {
        $value = str_replace(',', '.', trim((string) $value));
        return is_numeric($value) ? (float) $value : null;
    }

    public static function readings(array $details, string $row): array
    {
        return array_values(array_filter(
            array_map([self::class, 'number'], array_slice(array_values((array) data_get($details, "readings.$row", [])), 0, self::READINGS)),
            fn ($v) => $v !== null
        ));
    }

    /** Factor from the reference certificate unit to the UUC unit (1 when a unit is unknown) */
    public static function unitFactor(?string $from, ?string $to): float
    {
        $from = self::BAR_FACTORS[$from ?: 'Bar'] ?? null;
        $to = self::BAR_FACTORS[$to ?: 'Bar'] ?? null;

        return ($from && $to) ? $to / $from : 1.0;
    }

    /**
     * Drift of the standard per year from the max errors of two successive certificates of the reference standard.
     */
    public static function drift(array $details): ?float
    {
        $oldError = self::number(data_get($details, 'reference.old_error'));
        $newError = self::number(data_get($details, 'reference.new_error'));
        $oldDate = self::date(data_get($details, 'reference.old_date'));
        $newDate = self::date(data_get($details, 'reference.new_date'));
        if ($oldError === null || $newError === null || !$oldDate || !$newDate) {
            return null;
        }
        $days = $newDate->diffInDays($oldDate, false); // old date - new date, as on the sheet
        if ($days == 0) {
            return null;
        }

        return (($oldError - $newError) / $days) * 365.25;
    }

    private static function date($value): ?Carbon
    {
        if (!$value) {
            return null;
        }
        try {
            return Carbon::createFromFormat('d-m-Y', (string) $value)->startOfDay();
        } catch (\Throwable $e) {
            try {
                return Carbon::parse($value)->startOfDay();
            } catch (\Throwable $e) {
                return null;
            }
        }
    }

    private static function stdev(array $values): ?float
    {
        $n = count($values);
        if ($n < 2) {
            return null;
        }
        $mean = array_sum($values) / $n;

        return sqrt(array_sum(array_map(fn ($v) => ($v - $mean) ** 2, $values)) / ($n - 1));
    }

    /**
     * Rows cracking / set / reset: readings, mean, deviation, uncertainty components, U and status.
     */
    public static function calculate(array $details, string $unit = 'psi'): array
    {
        $set = self::number(data_get($details, 'set_pressure'));
        $refU = self::number(data_get($details, 'reference.uncertainty'));
        $uB1 = $refU === null ? null : $refU * self::unitFactor(data_get($details, 'reference.unit') ?: 'Bar', $unit);
        $drift = self::drift($details);
        $uB3 = $drift === null ? 0.0 : $drift / sqrt(3);

        $rows = [];
        foreach (['cracking', 'reset'] as $row) {
            $values = self::readings($details, $row);
            $mean = $values ? array_sum($values) / count($values) : null;
            $sd = self::stdev($values);
            $uA = $sd === null ? null : $sd / sqrt(3);
            $uc = ($uA === null || $uB1 === null) ? null : round(sqrt($uA ** 2 + $uB1 ** 2 + $uB3 ** 2), 5);

            $status = null;
            if ($mean !== null && $set !== null) {
                $status = $row === 'cracking'
                    ? (($mean > $set + 0.03 * $set || $mean < $set - 0.03 * $set) ? 'Failed' : 'Passed')
                    : (($mean < 0.75 * $set || $mean > $set) ? 'Failed' : 'Passed');
            }

            $rows[$row] = [
                'readings' => array_slice(array_values((array) data_get($details, "readings.$row", [])), 0, self::READINGS),
                'mean' => $mean,
                'deviation' => ($mean !== null && $set !== null) ? $mean - $set : null,
                'sd' => $sd,
                'uA' => $uA,
                'uB1' => $uB1,
                'uB3' => $uB3,
                'uc' => $uc,
                'U' => $uc === null ? null : round($uc * 2, 5),
                'status' => $status,
            ];
        }

        $rows['set'] = [
            'readings' => $set === null ? [] : array_fill(0, self::READINGS, data_get($details, 'set_pressure')),
            'mean' => $set,
        ];

        return [
            'set_pressure' => $set,
            'drift' => $drift,
            'rows' => $rows,
            'passed' => collect([$rows['cracking']['status'], $rows['reset']['status']])->filter()->every(fn ($s) => $s === 'Passed'),
        ];
    }

    /** Certificate formats: mean 1 decimal, deviation and U 3 decimals (sheet number formats) */
    public static function format(?float $value, int $decimals): string
    {
        if ($value === null) {
            return '';
        }
        $value = round($value, $decimals);

        return number_format($value == 0 ? 0 : $value, $decimals, '.', '');
    }
}
