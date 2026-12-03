<?php

namespace App\Models\Inspection\Calibration;

//		'TYPE_5' => 'Calibration Certificate (Pressure - Vacuum Gauge)',
/**
 * Pressure - Vacuum Gauge certificate (RS-CAL-P11-F03): the Pressure Gauge certificate with the pressure results and / or
 * the vacuum results (own calibration method, permissible error and expanded uncertainty), one page per table written in.
 */
class CalibrationVacuumGauge extends CalibrationPressureGauge
{
    protected $table = 'calibration_vacuum_gauges';

    public const RESULT_TABLES = ['results', 'vacuum_results'];

    public function __construct(array $attributes = [])
    {
        $this->mergeFillable([
            'vacuum_calibration_method',
            'vacuum_max_permissible_error',
            'vacuum_uncertainty',
        ]);

        parent::__construct($attributes);
    }

    /**
     * Rows of the vacuum results table, with its max corrections and range (range_max is the value nearest 0).
     */
    public function getVacuumResultsAttribute(): array
    {
        return $this->resultsTable('vacuum_results');
    }

    /**
     * Result tables printed on the certificate, in page order: 'results' (pressure) and / or 'vacuum_results'.
     * A table nobody wrote in is hidden: one table -> one page, both -> two pages (none yet -> the pressure table).
     */
    public function certificateTables(): array
    {
        $tables = array_values(array_filter(self::RESULT_TABLES, fn ($key) => !empty($this->resultsTable($key)['rows'])));

        return $tables ?: ['results'];
    }

	public function setVacuumCalibrationMethodAttribute($value)
	{
		$this->attributes['vacuum_calibration_method'] = $value === null ? null : str_replace(["\r\n", "\r"], "\n", $value);
	}
}
