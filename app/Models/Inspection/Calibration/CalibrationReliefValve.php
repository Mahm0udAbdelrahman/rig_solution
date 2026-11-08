<?php

namespace App\Models\Inspection\Calibration;

use App\Support\ReliefValveCalibration;

//		'TYPE_6' => 'Calibration Certificate (Pressure Relief Valve)',
/**
 * Pressure Relief Valve test certificate (RS-CAL-P11-F05, form RS-CAL-P11-F15): valve data, reference standard uncertainty
 * and drift, and 3 cracking / 3 reset readings in calibration_details; results calculated by ReliefValveCalibration.
 */
class CalibrationReliefValve extends CalibrationPressureGauge
{
    protected $table = 'calibration_relief_valves';

    public const RESULT_TABLES = [];

    public const MEDIUMS = ['Air', 'N₂', 'Water', 'Oil'];

    public const TEST_METHOD = "The instrument was calibrated against laboratory standards whose values are traceable to recognized National Standards API 527:2020, and Rig Solution Of Calibration laboratory method RS-WP-406,\n"
        . "The uncertainty limits quoted refer to the measured values only, with no account being taken of the instruments ability to maintain its calibration.\n"
        . 'The reported expanded uncertainty is based on a standard uncertainty multiplied by a coverage factor k=2, providing a level of confidence of approximately 95%.';

    public function __construct(array $attributes = [])
    {
        $this->mergeFillable(['test_chart']);

        parent::__construct($attributes);
    }

    /**
     * Cracking / set / reset rows of the certificate (mean, deviation, expanded uncertainty, status).
     */
    public function getReliefResultsAttribute(): array
    {
        return ReliefValveCalibration::calculate($this->calibration_details ?: [], $this->read_out_unit ?: 'psi');
    }
}
