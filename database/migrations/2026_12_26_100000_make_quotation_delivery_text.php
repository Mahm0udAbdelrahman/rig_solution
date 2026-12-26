<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Delivery promise of a quotation is free text, e.g. "48 hours after approval". Dates saved before stay as they are. */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('qutations', 'delivery')) {
            return;
        }

        // strict mode refuses to alter a table that holds old 0000-00-00 dates: it is off for this statement only
        $sqlMode = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");
        try {
            DB::statement('ALTER TABLE `qutations` MODIFY `delivery` VARCHAR(191) NULL');
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$sqlMode]);
        }
    }

    public function down(): void
    {
        // the column stays text: turning it back into a date would lose what was typed
    }
};
