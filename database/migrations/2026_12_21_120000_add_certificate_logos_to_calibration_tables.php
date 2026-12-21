<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Header logos of one calibration certificate (InspectionLogo::CERTIFICATE_LOGOS); null = the Header Logos setting of its type.
 */
return new class extends Migration
{
    private const TABLES = [
        'calibration_pressure_gauges', 'calibration_pressure_tests', 'calibration_vacuum_gauges', 'calibration_weight_indicators',
        'calibration_torques', 'calibration_relief_valves', 'calibration_breathing_valves', 'calibration_control_valves',
        'calibration_slew_bends', 'calibration_coils', 'calibration_ut_thicknesses', 'calibration_yokes',
        'calibration_uv_lamps', 'calibration_ultrasonic_flaw_detectors',
    ];

    public function up()
    {
        foreach (self::TABLES as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'certificate_logos')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('certificate_logos', 20)->nullable();
                });
            }
        }
    }

    public function down()
    {
        foreach (self::TABLES as $table) {
            if (Schema::hasColumn($table, 'certificate_logos')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('certificate_logos');
                });
            }
        }
    }
};
