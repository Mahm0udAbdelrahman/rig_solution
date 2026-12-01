<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Links between automatically created transactions:
 * - safe_transactions.bank_transaction_id: safe side of a bank <-> safe transfer
 * - safe_transactions.expense_id: safe payment created from an expense
 * - bank_transactions.safe_transaction_id: bank side of a safe <-> bank transfer
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('safe_transactions')) {
            Schema::table('safe_transactions', function (Blueprint $table) {
                if (!Schema::hasColumn('safe_transactions', 'bank_transaction_id')) {
                    $table->unsignedBigInteger('bank_transaction_id')->nullable()->index()->after('accountant_id');
                }
                if (!Schema::hasColumn('safe_transactions', 'expense_id')) {
                    $table->unsignedBigInteger('expense_id')->nullable()->index()->after('bank_transaction_id');
                }
            });
        }

        if (Schema::hasTable('bank_transactions') && !Schema::hasColumn('bank_transactions', 'safe_transaction_id')) {
            Schema::table('bank_transactions', function (Blueprint $table) {
                $table->unsignedBigInteger('safe_transaction_id')->nullable()->index()->after('accountant_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('safe_transactions')) {
            Schema::table('safe_transactions', function (Blueprint $table) {
                foreach (['bank_transaction_id', 'expense_id'] as $column) {
                    if (Schema::hasColumn('safe_transactions', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('bank_transactions') && Schema::hasColumn('bank_transactions', 'safe_transaction_id')) {
            Schema::table('bank_transactions', function (Blueprint $table) {
                $table->dropColumn('safe_transaction_id');
            });
        }
    }
};
