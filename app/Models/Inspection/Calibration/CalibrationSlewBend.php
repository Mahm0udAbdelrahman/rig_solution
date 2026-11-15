<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_9' => 'Calibration Certificate (Slew Bend Machine)',
/**
 * Slew Bend machine certificate (RS-CAL-P11-F09 REV 02), 2 pages: page 1 the force calibration against the load cell
 * (device_* fields), page 2 the displacement check against a second reference (calibration_details.reference2).
 * Errors are calculated like the sheet; the expanded uncertainties (%) are typed.
 */
class CalibrationSlewBend extends CalibrationPressureGauge
{
    protected $table = 'calibration_slew_bends';

    public const RESULT_TABLES = [];

    public const LOAD_METHOD = 'ISO 7500-1:2018 Part 1: Tension/Compression Testing Machines';

    public const DISPLACEMENT_METHOD = 'Customer Requirements Procedure (Methods for checking accuracy of displacement of thr bending press laser sensor)';

    public const LOAD_NOTES = "* The Device was calibrated according to the requirements of ISO/IESC 17025 and laboratory standards whose values are traceable to an accredited international standards.\n"
        . "* The calibration is carried out in accordance with Standard ISO 7500-1:2018 (Metallic materials Part -1 (Tension/compression testing machines - Calibration and verification of the force-measuring system).\n"
        . "* The uncertainty stated is the expanded uncertainty obtained by multiplying the standard uncertainty by the coverage factor k = 2.\n"
        . '* The value of the measurand lies within the assigned range of values with a probability of 95%. (UNCERTAINTIES IN THE APPLIED LOAD DOES NOT EXCEED O.OO2 KN).';

    public const ROWS = 8;

    /**
     * Page 1: error = applied load - UUT reading (sheet G38 = B38 - D38), error % = error / reading.
     */
    public function getLoadResultsAttribute(): array
    {
        return $this->errorRows('load', 'applied', 'reading', fn ($applied, $reading) => $applied - $reading);
    }

    /**
     * Page 2: error = indicated average - reference value (sheet G72 = D72 - B72), error % = error / indicated value.
     */
    public function getDisplacementResultsAttribute(): array
    {
        return $this->errorRows('displacement', 'reference', 'indicated', fn ($reference, $indicated) => $indicated - $reference);
    }

    private function errorRows(string $key, string $first, string $second, callable $error): array
    {
        return collect(data_get($this->calibration_details, $key, []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row[$first] ?? '')) !== '')
            ->map(function ($row) use ($first, $second, $error) {
                $a = self::typedNumber($row[$first] ?? null);
                $b = self::typedNumber($row[$second] ?? null);
                $value = ($a === null || $b === null) ? null : $error($a, $b);
                return $row + [
                    'error' => $value === null ? '' : number_format(round($value, 2) == 0 ? 0 : $value, 2, '.', ''),
                    'error_percent' => ($value === null || !$b) ? '' : number_format(round($value / $b * 100, 2) == 0 ? 0 : $value / $b * 100, 2, '.', '') . '%',
                ];
            })
            ->values()
            ->all();
    }
}
