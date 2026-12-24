<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * inspection_logos.logos: the header logos in print order, any number of them ([{id, path, drop}]);
 * null = a header logo not edited since, still using logo / second_logo / certificate_logos.
 * The choice of one certificate (certificate_logos of the calibration tables) becomes a list of ids: more room.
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
        if (!Schema::hasColumn('inspection_logos', 'logos')) {
            Schema::table('inspection_logos', function (Blueprint $table) {
                $table->json('logos')->nullable()->after('certificate_logos');
            });
        }

        // older certificates hold empty dates as 0000-00-00, which strict mode refuses while a table is altered:
        // it is off for these statements only, and the dates stay as they are
        $sqlMode = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");
        try {
            foreach (self::TABLES as $table) {
                if (Schema::hasColumn($table, 'certificate_logos')) {
                    DB::statement("ALTER TABLE `$table` MODIFY `certificate_logos` VARCHAR(191) NULL");
                }
            }
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$sqlMode]);
        }
    }

    public function down()
    {
        // the wider certificate_logos columns stay: narrowing them could cut a saved choice
        if (Schema::hasColumn('inspection_logos', 'logos')) {
            Schema::table('inspection_logos', function (Blueprint $table) {
                $table->dropColumn('logos');
            });
        }
    }
};
