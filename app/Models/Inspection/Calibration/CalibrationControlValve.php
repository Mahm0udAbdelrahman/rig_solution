<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_8' => 'Calibration Certificate (Control Valve)',
/**
 * Control Valve test certificate (RS-CAL-P11-F08): the linear valve table (input signal -> target / actual travel, hysteresis)
 * and / or the rotary valve table (input signal -> duration %, level / actual level °, hysteresis), one page per table
 * written in, each with its optional chart. Data in calibration_details.
 */
class CalibrationControlValve extends CalibrationPressureGauge
{
    protected $table = 'calibration_control_valves';

    public const RESULT_TABLES = [];

    public const MEDIUMS = ['Air', 'N₂', 'Water', 'Oil'];

    public const RESULTS = ['Passed', 'Failed'];

    public const FAIL_SAFE_ACTIONS = ['Fail Open  (FO)', 'Fail Close  (FC)', 'Fail Last Position  (FL)'];

    public const TEST_METHOD = 'The instrument was calibrated against laboratory standards whose values are traceable to recognized National StandardsRef: ASME B16.34 / API 598, and Rig Solution Of Calibration laboratory method RS-WP-407,';

    public const FUNCTIONAL_METHOD = "The instrument was calibrated against laboratory standards whose values are traceable to recognized National StandardsRef: ASME B16.34 / API 598, and Rig Solution Of Calibration laboratory method  RS-WP-407,\n"
        . "The uncertainty limits quoted refer to the measured values only, with no account being taken of the instruments ability to maintain its calibration.\n"
        . 'The reported expanded uncertainty is based on a standard uncertainty multiplied by a coverage factor k=2, providing a level of confidence of approximately 95%.';

    /** Page 1 pressure tests (no longer on the certificate; kept for old records): label, pressure, unit, holding time, holding unit, medium */
    public const PRESSURE_TESTS = [
        ["Hydrostatic Shell Test\n1.5% of MWP", '', 'PSI', '2', 'Min', 'Water'],
        ["High Pressure Seat Test\n1.1% of MWP", '', 'PSI', '2', 'Min', 'Water'],
        ["Low Pressure Gas Seat\nFrom 60 To 100", '60', 'PSI', '1', 'Min', 'N₂'],
    ];

    /** Linear valve table (calibration_details.travel): input signal (psi), position label, target travel %, open / close */
    public const TRAVEL_POINTS = [
        ['6.0', 'Start', '0', 'Fully Close'],
        ['12.0', '', '25', ''],
        ['18.0', '', '50', ''],
        ['24.0', '', '75', ''],
        ['30.0', 'Full', '100', 'Fully Open'],
    ];

    /** Rotary valve table (calibration_details.rotary): input signal (psi), duration valve %, level °, open / close */
    public const ROTARY_POINTS = [
        ['6.0', '0', '0', 'Fully Close'],
        ['12.0', '25', '90', ''],
        ['18.0', '50', '180', ''],
        ['24.0', '75', '270', ''],
        ['30.0', '100', '360', 'Fully Open'],
    ];

    /** Rows of a certificate table that have an input signal. */
    public function tableRows(string $key): array
    {
        return array_values(array_filter((array) data_get($this->calibration_details ?: [], $key, []), fn ($row) => is_array($row) && trim((string) ($row['signal'] ?? '')) !== ''));
    }

    /** A table is written in when one of its measured cells (actual / hysteresis) has a value. */
    public function tableFilled(string $key): bool
    {
        foreach ($this->tableRows($key) as $row) {
            if (trim((string) ($row['actual'] ?? '')) !== '' || trim((string) ($row['hysteresis'] ?? '')) !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * Tables printed on the certificate, in page order: the linear one ('travel') and / or the rotary one ('rotary').
     * A table nobody wrote in is hidden: one table -> one page, both -> two pages (none yet -> the linear table).
     */
    public function certificateTables(): array
    {
        $tables = array_values(array_filter(['travel', 'rotary'], fn ($key) => $this->tableFilled($key)));

        return $tables ?: ['travel'];
    }

    public function __construct(array $attributes = [])
    {
        $this->mergeFillable(['test_chart', 'test_chart_2']);

        parent::__construct($attributes);
    }
}
