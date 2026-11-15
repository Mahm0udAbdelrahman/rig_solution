<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_7' => 'Calibration Certificate (Breathing Valve)',
/**
 * Breathing Valve certificate (RS-CAL-P11-F07): pressure, vacuum and seat tightness readings (value / unit / remarks)
 * in calibration_details.results, one typed expanded uncertainty (no uncertainty calculation).
 */
class CalibrationBreathingValve extends CalibrationPressureGauge
{
    protected $table = 'calibration_breathing_valves';

    public const RESULT_TABLES = [];

    public const CALIBRATION_METHOD = "The designated device is Calibrated according to standard method API 527:July 2020 (R2025), and Rig Solution Of Calibration laboratory method RS-WP-404\n"
        . 'The reported expanded uncertainty is based on a standard uncertainty multiplied by a coverage factor k=2, providing a level of confidence of approximately 95%.';

    /** Result groups of the certificate: group title => [row key => [label, default unit]] */
    public const RESULT_GROUPS = [
        'Test Measurements' => [
            'start_open' => ['Start Open Pressure', 'm bar'],
            'initial_pop' => ['Initial Pop Pressure', 'N/A'],
        ],
        'Vaccum Measurements' => [
            'vacuum_start_open' => ['Start Open Pressure', 'm bar'],
            'reset_vacuum' => ['Reset Vaccum', 'm bar'],
        ],
        'Seat Tightness Test' => [
            'reseat' => ['Re-Seat Pressure', 'm bar'],
            'bubbles' => ['Bubbles Count', 'Bubble/Min'],
        ],
    ];
}
