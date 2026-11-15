<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * inspection_logos.certificate_logos: which header logos the calibration certificates show and in which order
     * (both | both_reversed | first | second); empty = both, logo first (as before).
     */
    public function up(): void
    {
        Schema::table('inspection_logos', function (Blueprint $table) {
            if (!Schema::hasColumn('inspection_logos', 'certificate_logos')) {
                $table->string('certificate_logos')->nullable()->after('second_logo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inspection_logos', function (Blueprint $table) {
            if (Schema::hasColumn('inspection_logos', 'certificate_logos')) {
                $table->dropColumn('certificate_logos');
            }
        });
    }
};
