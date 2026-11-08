<?php

namespace App\Models\Inspection\Calibration;

// 'TYPE_3' => 'Calibration Certificate (Yoke)',
/**
 * Yoke calibration certificate (RS-CAL-P11-F08 REV 02): the Pressure Gauge certificate fields; the reference test block
 * stays in calibration_details.traceability and the lifting result in calibration_details.calibration_result.
 */
class CalibrationYoke extends CalibrationPressureGauge
{
    protected $table = 'calibration_yokes';

    public const RESULT_TABLES = [];

    public const CALIBRATION_METHOD = 'The test was carried out according to ( ASTM E 709-21) and ( ASME-V-19 ) Standard Guide for Magnetic Particle Examination & Method for Magnetic Particle flaw detection.';

    public const REFERENCE_DESCRIPTION = 'Special Steel Test Block for Calibration of magnetic yokes';

    /**
     * Reference test block of the certificate (calibration_details.traceability; "calibration_date" holds its due date).
     */
    public function getYokeReferenceAttribute(): array
    {
        $traceability = data_get($this->calibration_details, 'traceability', []) ?: [];

        return [
            'description' => $traceability['reference_device'] ?? null,
            'manufacturer' => $traceability['manufacturer'] ?? null,
            'serial_number' => $traceability['serial_number'] ?? null,
            'certificate_number' => $traceability['certificate_number'] ?? null,
            'traceability' => $traceability['traceability'] ?? null,
            'due_date' => $traceability['calibration_date'] ?? null,
            'expanded_uncertainty' => $traceability['expanded_uncertainty'] ?? null,
        ];
    }
}
