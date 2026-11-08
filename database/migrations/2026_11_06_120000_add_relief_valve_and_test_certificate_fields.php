<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - calibration_relief_valves: Pressure Relief Valve test certificate (RS-CAL-P11-F05 / form RS-CAL-P11-F15)
     * - calibration_pressure_tests: Hydrostatic Pressure Test certificate (RS-CAL-P11-F06 / form RS-CAL-P11-F16)
     * - calibration_yokes: Yoke calibration certificate (RS-CAL-P11-F08 REV 02)
     * The two existing tables get the certificate fields of the Pressure Gauge report (columns added only).
     */
    private array $certificateColumns = [
        'due_period',
        'calibration_location',
        'range_from',
        'range_to',
        'digital_analog',
        'unit_segment_location',
        'temperature_tolerance',
        'temperature_uncertainty',
        'humidity_tolerance',
        'humidity_uncertainty',
        'device_accuracy',
        'device_traceability',
        'specification_status',
        'issued_by',
    ];

    private array $footers = [
        'App\\Models\\Inspection\\Calibration\\CalibrationReliefValve' => ['Calibration Certificate (Pressure Relief Valve)', 'RS-CAL-P11-F15', '#1', '01-01-2026', '#0', '01-01-2026'],
        'App\\Models\\Inspection\\Calibration\\CalibrationPressureTest' => ['Calibration Certificate (Pressure Test)', 'RS-CAL-P11-F16', '#1', '01-01-2026', '#0', '01-01-2026'],
        'App\\Models\\Inspection\\Calibration\\CalibrationYoke' => ['Calibration Certificate (Yoke)', 'RS-CAL-P11-08', '1', '01-06-2024', '1', '25-10-2026'],
    ];

    public function up(): void
    {
        if (!Schema::hasTable('calibration_relief_valves')) {
            Schema::create('calibration_relief_valves', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_request_id')->index();
                $table->string('code');
                $table->integer('sync')->default(false);
                $table->integer('updated')->nullable();
                $table->unsignedBigInteger('user_id_approved')->nullable()->default(null);
                $table->date('receipt_date')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('due_date')->nullable();
                $table->date('issue_date')->nullable();
                $table->string('contact_name')->nullable();
                $table->string('contact_info')->nullable();
                $table->string('temperature')->nullable();
                $table->string('relative_humidity')->nullable();
                $table->string('equipment_description')->nullable();
                $table->string('code_number')->nullable();
                $table->string('serial_number')->nullable();
                $table->string('manufacturer')->nullable();
                $table->string('model')->nullable();
                $table->string('range')->nullable();
                $table->string('type')->nullable();
                $table->string('resolution')->nullable();
                $table->string('read_out_unit')->nullable();
                $table->string('max_permissible_error')->nullable();
                $table->string('device_description')->nullable();
                $table->string('device_serial_number')->nullable();
                $table->string('device_manufacturer')->nullable();
                $table->string('device_model')->nullable();
                $table->string('device_range')->nullable();
                $table->string('device_resolution')->nullable();
                $table->date('device_calibration_date')->nullable();
                $table->string('certificate_number')->nullable();
                $table->text('calibration_method')->nullable();
                $table->string('reported_unit')->nullable();
                $table->string('accuracy')->nullable();
                $table->string('uncertainty')->nullable();
                $table->text('calibration_details')->nullable();
                $table->text('statement')->nullable();
                $table->timestamps();
            });
        }

        foreach (['calibration_relief_valves', 'calibration_pressure_tests', 'calibration_yokes'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                foreach ($this->certificateColumns as $column) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $table->string($column)->nullable();
                    }
                }
                if (!Schema::hasColumn($tableName, 'remarks')) {
                    $table->text('remarks')->nullable();
                }
                if (!Schema::hasColumn($tableName, 'user_id_issued')) {
                    $table->unsignedBigInteger('user_id_issued')->nullable();
                }
                // pressure chart printed in the results of the test certificates
                if ($tableName !== 'calibration_yokes' && !Schema::hasColumn($tableName, 'test_chart')) {
                    $table->string('test_chart')->nullable();
                }
            });
        }

        // the method texts do not fit in a varchar(255)
        foreach (['calibration_pressure_tests', 'calibration_yokes'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->text('calibration_method')->nullable()->change();
            });
        }

        foreach ($this->footers as $model => [$name, $formNo, $issueNo, $issueDate, $revisionNo, $revisionDate]) {
            DB::table('footer_values')->updateOrInsert(['related_inspection' => $model], [
                'name' => $name,
                'form_no' => $formNo,
                'issue_no' => $issueNo,
                'issue_date' => $issueDate,
                'revision_no' => $revisionNo,
                'revision_date' => $revisionDate,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('footer_values')->where('related_inspection', 'App\\Models\\Inspection\\Calibration\\CalibrationReliefValve')->delete();
        Schema::dropIfExists('calibration_relief_valves');

        foreach (['calibration_pressure_tests', 'calibration_yokes'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                foreach (array_merge($this->certificateColumns, ['remarks', 'user_id_issued', 'test_chart']) as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
