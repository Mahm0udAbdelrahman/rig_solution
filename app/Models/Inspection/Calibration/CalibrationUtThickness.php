<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_11' => 'Calibration Certificate (UT Thickness Gauge)',
/**
 * UT thickness gauge certificate (RS-CAL-P11-F13 REV 02): nominal / measured values with error, typed expanded uncertainty
 * and tolerance limit per row, and the as-found / as-left condition, in calibration_details.
 */
class CalibrationUtThickness extends CalibrationPressureGauge
{
    protected $table = 'calibration_ut_thicknesses';

    public const RESULT_TABLES = [];

    public const ROWS = 8;

    public const UNITS = ['inch', 'mm'];

    public const CALIBRATION_METHOD = 'This instrument has been calibrated according to ASTM E797-E797M-10 standard for ultra thickness gauge calibration and using instruments, which are calibrated in primary accredited Laboratory / NIS (traceable to SI Units) and / or customer procedure, based on a standard uncertainty multiplied by a coverrage factor k = 2 providing a level of confidence 95%';

    /** Rows with error = measured - nominal, 3 decimals like the sheet (0.2283 - 0.2 -> 0.028) */
    public function getUtResultsAttribute(): array
    {
        return collect(data_get($this->calibration_details, 'readings', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['nominal'] ?? '')) !== '')
            ->map(function ($row) {
                $nominal = self::typedNumber($row['nominal'] ?? null);
                $measured = self::typedNumber($row['measured'] ?? null);
                $error = ($nominal === null || $measured === null) ? null : round($measured - $nominal, 3);
                return $row + ['error' => $error === null ? '' : number_format($error == 0 ? 0 : $error, 3, '.', '')];
            })
            ->values()
            ->all();
    }
}
