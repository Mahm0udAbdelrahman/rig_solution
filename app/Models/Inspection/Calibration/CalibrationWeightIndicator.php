<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_12' => 'Calibration Certificate (Weight Indicator Gauge)',
/**
 * Weight Indicator Gauge certificate (RS-CAL-P11-F04): the Pressure Gauge certificate (corrections REF - UUC, typed expanded
 * uncertainty) with the UUC reading also in the weight unit (calibration_details.results.*.weight_reading / weight_unit).
 */
class CalibrationWeightIndicator extends CalibrationPressureGauge
{
    protected $table = 'calibration_weight_indicators';
}
