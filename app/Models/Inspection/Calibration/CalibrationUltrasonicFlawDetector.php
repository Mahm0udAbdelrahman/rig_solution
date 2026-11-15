<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_13' => 'Calibration Certificate (Ultrasonic Flaw Detector)',
/**
 * Ultrasonic Flaw Detector certificate (RS-CAL-P11-F14 REV 02): up to 3 reference blocks, the deviation from linearity of
 * echoes 1-10 and the measured statement values (average deviation, typed Uexp, probe / display delay, penetration echoes)
 * in calibration_details. No uncertainty calculation.
 */
class CalibrationUltrasonicFlawDetector extends CalibrationPressureGauge
{
    protected $table = 'calibration_ultrasonic_flaw_detectors';

    public const RESULT_TABLES = [];

    public const ECHOES = [1 => '1st', 2 => '2nd', 3 => '3rd', 4 => '4th', 5 => '5th', 6 => '6th', 7 => '7th', 8 => '8th', 9 => '9th', 10 => '10th'];

    public const REFERENCES = 3;

    public const CALIBRATION_METHOD = "The calibration was Carried out according to ASTM E 317-21 \" Standard Practice for Evaluating Performance Characteristics of\n"
        . 'Ultrasonic Pulse-Echo Testing Instruments and Systems without the Use of Electronic Measurement Instruments"';

    public const CLOSING_LINE = '• The data in the above table a applies only to those items Specifically on Listed this calibration certificate.';

    /** Reference blocks of the certificate (rows with a description) */
    public function getFlawReferencesAttribute(): array
    {
        return collect(data_get($this->calibration_details, 'references', []))
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['description'] ?? '')) !== '')
            ->values()
            ->all();
    }

    /**
     * Measured lines of the statement (sheet B42), written from the entered values; a line is left out while its values are empty.
     */
    public function getFlawStatementLinesAttribute(): array
    {
        $details = $this->calibration_details ?: [];
        $value = fn ($key) => trim((string) data_get($details, $key, ''));
        $lines = [];
        if ($value('average_deviation') !== '' || trim((string) $this->uncertainty) !== '') {
            $lines[] = '• The amplifier is linear with average deviation ' . $value('average_deviation')
                . (trim((string) $this->uncertainty) !== '' ? '      • The expanded uncertainty (Uexp) is ± ' . ltrim(trim((string) $this->uncertainty), '± ') : '');
        }
        if ($value('probe_delay') !== '' || $value('display_delay') !== '') {
            $lines[] = '• The time base is linear with probe delay of ' . $value('probe_delay') . ' and display delay of ' . $value('display_delay') . ' mm.';
        }
        if ($value('penetration_echoes') !== '') {
            $lines[] = '• The penetration power at maximum gain with low accepted echo to noise ratio is expressed as ' . $value('penetration_echoes')
                . ' echoes that can be obtained from the cylindrical Perspex piece of the ultrasonic reference VI.';
        }
        $lines[] = self::CLOSING_LINE;

        return $lines;
    }
}
