<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_14' => 'Calibration Certificate (UV Lamp)',
/**
 * UV Lamp certificate (RS-CAL-P11-F13 UV Lamp Calibration REV 02): the reference UV light meter (device_* fields, its
 * expanded uncertainty typed in device_accuracy) and the reference unit reading at a distance, in calibration_details.
 */
class CalibrationUvLamp extends CalibrationPressureGauge
{
    protected $table = 'calibration_uv_lamps';

    public const RESULT_TABLES = [];

    public const CALIBRATION_METHOD = 'This instrument has been calibrated according to ( DS-1 ), ( API 5A5 ),( ASTM E3022-18 ) and ( ASTM E2297-23 ) standards.';
}
