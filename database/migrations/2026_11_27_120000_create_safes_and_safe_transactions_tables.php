<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('safes')) {
            Schema::create('safes', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable()->index();
                $table->string('safe_name')->nullable();
                $table->string('custodian')->nullable();
                $table->string('location')->nullable();
                $table->string('currency', 20)->nullable()->default('EGP');
                $table->unsignedBigInteger('chart_account_id')->nullable()->index();
                $table->decimal('opening_balance', 15, 2)->nullable()->default(0);
                $table->date('opening_date')->nullable();
                $table->decimal('current_balance', 15, 2)->nullable()->default(0);
                $table->tinyInteger('is_active')->nullable()->default(1);
                $table->text('note')->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('approved_by')->nullable()->index();
                $table->integer('sync')->nullable();
                $table->integer('updated')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('safe_transactions')) {
            Schema::create('safe_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable()->index();
                $table->unsignedBigInteger('safe_id')->index();
                $table->unsignedBigInteger('job_request_id')->nullable()->index();
                $table->unsignedBigInteger('payment_id')->nullable()->index();
                $table->unsignedBigInteger('accountant_id')->nullable()->index();
                $table->unsignedBigInteger('counter_account_id')->nullable()->index();
                $table->enum('direction', ['in', 'out'])->default('in');
                $table->enum('category', ['deposit', 'withdraw', 'transfer', 'adjustment', 'fee', 'other'])->default('deposit');
                $table->string('source_type')->nullable()->default('manual');
                $table->date('transaction_date')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->string('reference_no')->nullable();
                $table->string('status')->nullable()->default('draft');
                $table->text('note')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable()->index();
                $table->timestamp('approved_at')->nullable();
                $table->tinyInteger('is_posted')->nullable()->default(0);
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->integer('sync')->nullable();
                $table->integer('updated')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('safe_transactions');
        Schema::dropIfExists('safes');
    }
};
