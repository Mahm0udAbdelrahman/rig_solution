<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_10' => 'Calibration Certificate (Coil Verification)',
/**
 * Coil verification certificate (RS-CAL-P11-F11 REV 02): up to 3 reference standards and 5 DC current points
 * (applied / measured / error / typed expanded uncertainty) in calibration_details.
 */
class CalibrationCoil extends CalibrationPressureGauge
{
    protected $table = 'calibration_coils';

    public const RESULT_TABLES = [];

    public const POINTS = 5;

    public const REFERENCES = 3;

    public const CALIBRATION_METHOD = 'This instrument has been calibrated according to TH HILL DS-1, API Specification 5CT and API 5A5 standards.';

    /** Reference standards of the certificate (rows with a description) */
    public function getCoilReferencesAttribute(): array
    {
        return collect(data_get($this->calibration_details, 'references', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['description'] ?? '')) !== '')
            ->values()
            ->all();
    }

    /** Current points with error = measured - applied, in the decimals typed (sheet G33 = G32 - G31) */
    public function getCoilPointsAttribute(): array
    {
        // keyed 1..POINTS like the form fields
        return collect(range(1, self::POINTS))->mapWithKeys(function ($i) {
            $point = (array) data_get($this->calibration_details, "points.$i", []);
            $point['error'] = self::correction($point['applied'] ?? null, $point['measured'] ?? null) ?? '';
            return [$i => $point];
        })->all();
    }
}
