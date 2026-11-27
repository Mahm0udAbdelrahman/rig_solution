<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('expenses') && !Schema::hasColumn('expenses', 'entry_lines')) {
            Schema::table('expenses', function (Blueprint $table) {
                // Journal lines entered on the expense form: [{chart_account_id, line_type, amount, note}]
                $table->longText('entry_lines')->nullable()->after('expense_account_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('expenses') && Schema::hasColumn('expenses', 'entry_lines')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->dropColumn('entry_lines');
            });
        }
    }
};
