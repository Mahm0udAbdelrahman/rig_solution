<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quotation in the client's design (QP-2026-12-03): an Inspection and a Calibration form, a validity date, and the
 * standard services and terms a new quotation starts with. Quotations made before keep kind = null.
 */
return new class extends Migration
{
    /** Footer of the two printed forms, editable in General Info > Footer Values. */
    private const FOOTERS = [
        'App\Models\WorkFlow\Qutation#inspection' => ['Quotation - Inspection', 'RS-IMS-P15-F04A'],
        'App\Models\WorkFlow\Qutation#calibration' => ['Quotation - Calibration', 'RS-IMS-P15-F04B'],
    ];

    public function up(): void
    {
        Schema::table('qutations', function (Blueprint $table) {
            if (!Schema::hasColumn('qutations', 'kind')) {
                $table->string('kind', 20)->nullable();
            }
            if (!Schema::hasColumn('qutations', 'validity')) {
                $table->string('validity', 20)->nullable();
            }
        });

        if (!Schema::hasTable('quotation_templates')) {
            Schema::create('quotation_templates', function (Blueprint $table) {
                $table->id();
                $table->string('kind', 20)->unique();
                $table->longText('items')->nullable();
                $table->longText('terms')->nullable();
                $table->longText('payments')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('footer_values')) {
            foreach (self::FOOTERS as $key => [$name, $formNo]) {
                if (!DB::table('footer_values')->where('related_inspection', $key)->exists()) {
                    DB::table('footer_values')->insert([
                        'related_inspection' => $key,
                        'name' => $name,
                        'form_no' => $formNo,
                        'issue_no' => '01',
                        'issue_date' => '01 January 2024',
                        'revision_no' => '03',
                        'revision_date' => '01 July 2026',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('footer_values')) {
            DB::table('footer_values')->whereIn('related_inspection', array_keys(self::FOOTERS))->delete();
        }
        Schema::dropIfExists('quotation_templates');
        Schema::table('qutations', fn (Blueprint $table) => $table->dropColumn(['kind', 'validity']));
    }
};
