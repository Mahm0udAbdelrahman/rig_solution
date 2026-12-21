<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ISO footer of the flow work documents, editable from General Info > Footer Values like the inspection reports.
 * Seeded with the footer the documents printed until now.
 */
return new class extends Migration
{
    private const ROWS = [
        'App\Models\WorkFlow\JobRequest' => ['Job Control Form (JCF)', 'RSE-GF-01', '05'],
        'App\Models\WorkFlow\Qutation' => ['Quotation', 'RSE-GF-02', '03'],
        'App\Models\WorkFlow\PackingSlip' => ['Packing Slip', 'RSE-GF-03', '04'],
        'App\Models\WorkFlow\Invoice' => ['Invoice', 'RSE-GF-04', '06'],
        'App\Models\WorkFlow\ServiceTicket' => ['Service Ticket', 'RSE-GF-05', '04'],
    ];

    public function up()
    {
        if (!Schema::hasTable('footer_values')) {
            return;
        }

        foreach (self::ROWS as $class => [$name, $formNo, $issueNo]) {
            if (DB::table('footer_values')->where('related_inspection', $class)->exists()) {
                continue;
            }
            DB::table('footer_values')->insert([
                'related_inspection' => $class,
                'name' => $name,
                'form_no' => $formNo,
                'issue_no' => $issueNo,
                'issue_date' => 'Nov 2021',
                'revision_no' => '',
                'revision_date' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        if (Schema::hasTable('footer_values')) {
            DB::table('footer_values')->whereIn('related_inspection', array_keys(self::ROWS))->delete();
        }
    }
};
