<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Earlier versions (REVs) of the flow work documents: Quotation, Packing Slip, Service Ticket and Invoice.
 * The document's own row always holds the latest version, so totals, payments and lists keep reading one row per document.
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('work_flow_revisions')) {
            return;
        }

        Schema::create('work_flow_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('document_type');
            $table->unsignedBigInteger('document_id');
            $table->unsignedInteger('revision_no');
            $table->longText('snapshot');
            // who replaced this version (the editor of the next REV); created_at is when
            $table->unsignedBigInteger('replaced_by')->nullable();
            $table->timestamps();
            $table->unique(['document_type', 'document_id', 'revision_no'], 'work_flow_revisions_document_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_flow_revisions');
    }
};
