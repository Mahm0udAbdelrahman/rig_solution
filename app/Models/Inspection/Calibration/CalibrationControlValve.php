<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_8' => 'Calibration Certificate (Control Valve)',
/**
 * Control Valve certificate (RS-CAL-P11-F08), 2 pages: hydrostatic / pneumatic pressure tests with a pressure chart, then the
 * functional test (input signal -> target / actual travel, hysteresis) with a travel chart. Data in calibration_details.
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

    /** Page 1 pressure tests: label, pressure, unit, holding time, holding unit, medium */
    public const PRESSURE_TESTS = [
        ["Hydrostatic Shell Test\n1.5% of MWP", '', 'PSI', '2', 'Min', 'Water'],
        ["High Pressure Seat Test\n1.1% of MWP", '', 'PSI', '2', 'Min', 'Water'],
        ["Low Pressure Gas Seat\nFrom 60 To 100", '60', 'PSI', '1', 'Min', 'N₂'],
    ];

    /** Page 2 functional test: input signal (psi), position label, target travel %, open / closed */
    public const TRAVEL_POINTS = [
        ['6', 'Start', '0', 'Open'],
        ['12', '', '25', ''],
        ['18', '', '50', ''],
        ['24', '', '75', ''],
        ['30', 'Full', '100', 'Closed'],
    ];

    public function __construct(array $attributes = [])
    {
        $this->mergeFillable(['test_chart', 'test_chart_2']);

        parent::__construct($attributes);
    }
}
