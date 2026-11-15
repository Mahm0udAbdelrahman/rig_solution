<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Five calibration certificates on the Pressure Gauge certificate fields (uncertainties are typed, not calculated):
     * - calibration_breathing_valves: Breathing Valve (RS-CAL-P11-F07)
     * - calibration_control_valves: Control Valve, 2 pages with 2 optional pressure charts (RS-CAL-P11-F08)
     * - calibration_slew_bends: Slew Bend machine, 2 pages: load and displacement (RS-CAL-P11-F09)
     * - calibration_coils: Coil verification (RS-CAL-P11-F11)
     * - calibration_ut_thicknesses: UT thickness gauge (RS-CAL-P11-F13)
     * Report-specific data (results tables, second reference standard, ...) is kept in calibration_details.
     */
    private array $tables = [
        'calibration_breathing_valves' => ['App\\Models\\Inspection\\Calibration\\CalibrationBreathingValve', 'Calibration Certificate (Breathing Valve)', 'RS-CAL-P11-07', '1', '01-01-2022', '0', '01-01-2022'],
        'calibration_control_valves' => ['App\\Models\\Inspection\\Calibration\\CalibrationControlValve', 'Calibration Certificate (Control Valve)', 'RS-CAL-P11-F08', '#1', '01-01-2026', '#0', '01-01-2026'],
        'calibration_slew_bends' => ['App\\Models\\Inspection\\Calibration\\CalibrationSlewBend', 'Calibration Certificate (Slew Bend Machine)', 'RS-CAL-P11-09', '1', '01-01-2022', '2', '01-10-2025'],
        'calibration_coils' => ['App\\Models\\Inspection\\Calibration\\CalibrationCoil', 'Calibration Certificate (Coil Verification)', 'RS-CAL-P11-11', '1', '01-01-2025', '2', '25-10-2026'],
        'calibration_ut_thicknesses' => ['App\\Models\\Inspection\\Calibration\\CalibrationUtThickness', 'Calibration Certificate (UT Thickness Gauge)', 'RS-CAL-P11-F13', '1', '01-01-2026', '2', '25-10-2026'],
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName => [$model, $name, $formNo, $issueNo, $issueDate, $revisionNo, $revisionDate]) {
            if (!Schema::hasTable($tableName)) {
                Schema::create($tableName, function (Blueprint $table) use ($tableName) {
                    $table->id();
                    $table->unsignedBigInteger('job_request_id')->index();
                    $table->string('code');
                    $table->integer('sync')->default(false);
                    $table->integer('updated')->nullable();
                    $table->unsignedBigInteger('user_id_approved')->nullable()->default(null);
                    $table->date('receipt_date')->nullable();
                    $table->date('calibration_date')->nullable();
                    $table->date('due_date')->nullable();
                    $table->string('due_period')->nullable();
                    $table->date('issue_date')->nullable();
                    $table->string('contact_name')->nullable();
                    $table->string('contact_info')->nullable();
                    $table->string('calibration_location')->nullable();
                    $table->string('temperature')->nullable();
                    $table->string('temperature_tolerance')->nullable();
                    $table->string('temperature_uncertainty')->nullable();
                    $table->string('relative_humidity')->nullable();
                    $table->string('humidity_tolerance')->nullable();
                    $table->string('humidity_uncertainty')->nullable();
                    $table->string('equipment_description')->nullable();
                    $table->string('code_number')->nullable();
                    $table->string('serial_number')->nullable();
                    $table->string('manufacturer')->nullable();
                    $table->string('model')->nullable();
                    $table->string('range')->nullable();
                    $table->string('range_from')->nullable();
                    $table->string('range_to')->nullable();
                    $table->string('type')->nullable();
                    $table->string('resolution')->nullable();
                    $table->string('read_out_unit')->nullable();
                    $table->string('digital_analog')->nullable();
                    $table->string('unit_segment_location')->nullable();
                    $table->string('max_permissible_error')->nullable();
                    $table->string('device_description')->nullable();
                    $table->string('device_serial_number')->nullable();
                    $table->string('device_manufacturer')->nullable();
                    $table->string('device_model')->nullable();
                    $table->string('device_range')->nullable();
                    $table->string('device_resolution')->nullable();
                    $table->string('device_accuracy')->nullable();
                    $table->string('device_traceability')->nullable();
                    $table->date('device_calibration_date')->nullable();
                    $table->string('certificate_number')->nullable();
                    $table->text('calibration_method')->nullable();
                    $table->string('reported_unit')->nullable();
                    $table->string('accuracy')->nullable();
                    $table->string('uncertainty')->nullable();
                    $table->text('calibration_details')->nullable();
                    $table->string('specification_status')->nullable();
                    $table->text('remarks')->nullable();
                    $table->text('statement')->nullable();
                    $table->string('issued_by')->nullable();
                    $table->unsignedBigInteger('user_id_issued')->nullable();
                    if ($tableName === 'calibration_control_valves') {
                        // pressure chart of page 1 and travel chart of page 2
                        $table->string('test_chart')->nullable();
                        $table->string('test_chart_2')->nullable();
                    }
                    $table->timestamps();
                });
            }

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
        foreach ($this->tables as $tableName => [$model]) {
            DB::table('footer_values')->where('related_inspection', $model)->delete();
            Schema::dropIfExists($tableName);
        }
    }
};
