<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Every inspection list and count looks for a newer REV of each report (InspectionReport::applyLatestRevision),
 * and the menu counters look up the documents of each JCF on every page.
 */
return new class extends Migration
{
    private const REVISION_INDEX = 'inspection_reports_revision_idx';

    private const JCF_TABLES = ['inspection_reports', 'qutations', 'packing_slips', 'service_tickets', 'invoices', 'payments'];

    public function up(): void
    {
        // old rows can hold 0000-00-00 dates, which strict mode may refuse while a table is altered
        $sqlMode = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");
        try {
            $this->addIndexes();
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$sqlMode]);
        }
    }

    private function addIndexes(): void
    {
        if (Schema::hasColumns('inspection_reports', ['reportable_type', 'job_request_id', 'code'])
            && !$this->hasIndex('inspection_reports', self::REVISION_INDEX)) {
            Schema::table('inspection_reports', function (Blueprint $table) {
                $table->index(['reportable_type', 'job_request_id', 'code', 'id'], self::REVISION_INDEX);
            });
        }

        foreach (self::JCF_TABLES as $tableName) {
            if (Schema::hasColumn($tableName, 'job_request_id') && !$this->startsAnIndex($tableName, 'job_request_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->index(['job_request_id'], $tableName . '_jcf_idx');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::JCF_TABLES as $tableName) {
            if ($this->hasIndex($tableName, $tableName . '_jcf_idx')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropIndex($tableName . '_jcf_idx'));
            }
        }
        if ($this->hasIndex('inspection_reports', self::REVISION_INDEX)) {
            Schema::table('inspection_reports', fn (Blueprint $table) => $table->dropIndex(self::REVISION_INDEX));
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        return $this->statistics($table)->where('index_name', $index)->exists();
    }

    private function startsAnIndex(string $table, string $column): bool
    {
        return $this->statistics($table)->where('column_name', $column)->where('seq_in_index', 1)->exists();
    }

    private function statistics(string $table)
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table);
    }
};
