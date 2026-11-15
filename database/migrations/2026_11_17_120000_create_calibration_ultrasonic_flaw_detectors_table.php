<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ultrasonic Flaw Detector calibration certificate (RS-CAL-P11-F14 REV 02): the Pressure Gauge certificate fields; the
     * reference blocks, the 10 echo deviations from linearity and the measured statement values live in calibration_details.
     */
    public function up(): void
    {
        if (!Schema::hasTable('calibration_ultrasonic_flaw_detectors')) {
            Schema::create('calibration_ultrasonic_flaw_detectors', function (Blueprint $table) {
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
                $table->timestamps();
            });
        }

        DB::table('footer_values')->updateOrInsert(['related_inspection' => 'App\\Models\\Inspection\\Calibration\\CalibrationUltrasonicFlawDetector'], [
            'name' => 'Calibration Certificate (Ultrasonic Flaw Detector)',
            'form_no' => 'RS-CAL-P11-14',
            'issue_no' => '1',
            'issue_date' => '01-06-2024',
            'revision_no' => '1',
            'revision_date' => '25-10-2026',
        ]);
    }

    public function down(): void
    {
        DB::table('footer_values')->where('related_inspection', 'App\\Models\\Inspection\\Calibration\\CalibrationUltrasonicFlawDetector')->delete();
        Schema::dropIfExists('calibration_ultrasonic_flaw_detectors');
    }
};
