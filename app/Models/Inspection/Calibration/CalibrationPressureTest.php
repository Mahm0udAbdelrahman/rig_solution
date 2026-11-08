<?php

namespace App\Models\Inspection\Calibration;

//'TYPE_1' => 'Calibration Certificate (Pressure Test)',
/**
 * Hydrostatic Pressure Test certificate (RS-CAL-P11-F06, form RS-CAL-P11-F16): the Pressure Gauge certificate fields
 * plus the test data in calibration_details (working / test pressure, low and high pressure stages, result).
 * Reports made before this layout kept their test in calibration_details.test_parameters: see getHydroTestAttribute().
 */
class CalibrationPressureTest extends CalibrationPressureGauge
{
    protected $table = 'calibration_pressure_tests';

    public const RESULT_TABLES = [];

    public const MEDIUMS = ['Water', 'Oil', 'Air', 'N₂'];

    public const RESULTS = ['Passed', 'Failed'];

    public const TEST_METHOD = 'API RP 1110:2022';

    public function __construct(array $attributes = [])
    {
        $this->mergeFillable(['test_chart']);

        parent::__construct($attributes);
    }

    /**
     * Test data of the certificate, with the values of the older Pressure Test form when the new ones are empty.
     */
    public function getHydroTestAttribute(): array
    {
        $details = $this->calibration_details ?: [];
        $old = $details['test_parameters'] ?? [];
        $pick = function (...$values) {
            foreach ($values as $value) {
                if ($value !== null && trim((string) $value) !== '') {
                    return trim((string) $value);
                }
            }
            return null;
        };
        $oldResult = ['pass' => 'Passed', 'fail' => 'Failed'][$old['result_condition'] ?? $details['result_condition'] ?? ''] ?? null;
        $testPressure = $pick($details['test_pressure'] ?? null, $old['actual_test'] ?? null, $old['required_test_pressure'] ?? null);

        return [
            'unit' => $pick($this->read_out_unit, $old['unit'] ?? null, 'psi'),
            'working_pressure' => $pick($details['working_pressure'] ?? null, $old ? $this->range : null),
            'test_pressure' => $testPressure,
            'size_fitting' => $pick($details['size_fitting'] ?? null),
            'length_capacity' => $pick($details['length_capacity'] ?? null),
            'medium' => $pick($details['medium'] ?? null, $old['test_fluid'] ?? null),
            'test_site' => $pick($details['test_site'] ?? null, 'lab'),
            'low_pressure' => $pick($details['low_pressure'] ?? null),
            'low_holding' => $pick($details['low_holding'] ?? null),
            'low_temperature' => $pick($details['low_temperature'] ?? null),
            'high_pressure' => $pick($details['high_pressure'] ?? null, $old ? $testPressure : null),
            'high_holding' => $pick($details['high_holding'] ?? null, $old['test_time_duration'] ?? null),
            'high_temperature' => $pick($details['high_temperature'] ?? null, $old['test_fluid_temperature'] ?? null),
            'holding_unit' => $pick($details['holding_unit'] ?? null, $old ? '' : 'min'),
            'result' => $pick($details['result'] ?? null, $oldResult),
        ];
    }
}
