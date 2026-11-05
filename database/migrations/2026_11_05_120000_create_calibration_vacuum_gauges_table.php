<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pressure - Vacuum Gauge calibration certificate (RS-CAL-P11-F03): the Pressure Gauge columns plus the vacuum
     * results page (its calibration method, permissible error and expanded uncertainty; the readings are stored in
     * calibration_details.vacuum_results).
     */
    public function up(): void
    {
        if (!Schema::hasTable('calibration_vacuum_gauges')) {
            Schema::create('calibration_vacuum_gauges', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_request_id')->index();
                $table->string('code');
                $table->integer('sync')->default(false);
                $table->integer('updated')->nullable();
                $table->unsignedBigInteger('user_id_approved')->nullable()->default(null);
                // calibration details
                $table->date('receipt_date')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('due_date')->nullable();
                $table->string('due_period')->nullable();
                $table->date('issue_date')->nullable();
                $table->string('contact_name')->nullable();
                $table->string('contact_info')->nullable();
                $table->string('calibration_location')->nullable();
                // environment conditions
                $table->string('temperature')->nullable();
                $table->string('temperature_tolerance')->nullable();
                $table->string('temperature_uncertainty')->nullable();
                $table->string('relative_humidity')->nullable();
                $table->string('humidity_tolerance')->nullable();
                $table->string('humidity_uncertainty')->nullable();
                // unit under calibration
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
                $table->string('vacuum_max_permissible_error')->nullable();
                // reference equipment used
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
                // calibration method of the pressure and of the vacuum results page
                $table->text('calibration_method')->nullable();
                $table->text('vacuum_calibration_method')->nullable();
                $table->string('reported_unit')->nullable();
                // calibration test results
                $table->string('accuracy')->nullable();
                $table->string('uncertainty')->nullable();
                $table->string('vacuum_uncertainty')->nullable();
                $table->text('calibration_details')->nullable();
                // statement of calibration
                $table->string('specification_status')->nullable();
                $table->text('remarks')->nullable();
                $table->text('statement')->nullable();
                $table->string('issued_by')->nullable();
                $table->unsignedBigInteger('user_id_issued')->nullable();
                $table->timestamps();
            });
        }

        $model = 'App\\Models\\Inspection\\Calibration\\CalibrationVacuumGauge';
        if (!DB::table('footer_values')->where('related_inspection', $model)->exists()) {
            DB::table('footer_values')->insert([
                'related_inspection' => $model,
                'name' => 'Calibration Certificate (Pressure - Vacuum Gauge)',
                'form_no' => 'RS-CAL-P11-F03',
                'issue_no' => '02',
                'issue_date' => '01-07-2026',
                'revision_no' => '00',
                'revision_date' => '01-07-2026',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('footer_values')->where('related_inspection', 'App\\Models\\Inspection\\Calibration\\CalibrationVacuumGauge')->delete();
        Schema::dropIfExists('calibration_vacuum_gauges');
    }
};
