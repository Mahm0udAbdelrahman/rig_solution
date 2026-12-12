<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Subs Dimensional reports 025-029 were created on JCF 026-970 and then edited
 * onto JCF 026-962. The edit moved subs_dimensionals.job_request_id but left
 * inspection_reports on 026-970, so the JCF overview showed them under the
 * wrong JCF. They belong to 026-962: move their inspection reports there and
 * renumber them 014-018, the next free numbers of 026-962.
 *
 * Each row is changed only if it is still in the broken state, so running this
 * on a database without these rows (or already fixed) changes nothing.
 */
return new class extends Migration
{
    private const TYPE = 'App\\Models\\Inspection\\Tubular\\SubsDimensional';

    // subs_dimensionals.id => [old code, new code]
    private const MOVES = [
        5017 => ['025', '014'],
        5018 => ['026', '015'],
        5020 => ['027', '016'],
        5021 => ['028', '017'],
        5022 => ['029', '018'],
    ];

    public function up(): void
    {
        $this->move('026-970', '026-962', 0, 1);
    }

    public function down(): void
    {
        $this->move('026-962', '026-970', 1, 0);
    }

    private function move(string $fromJcf, string $toJcf, int $fromIndex, int $toIndex): void
    {
        $fromId = DB::table('job_requests')->where('code', $fromJcf)->value('id');
        $toId = DB::table('job_requests')->where('code', $toJcf)->value('id');
        $jcf962 = DB::table('job_requests')->where('code', '026-962')->value('id');
        if (!$fromId || !$toId || !$jcf962) {
            return;
        }

        DB::transaction(function () use ($fromId, $toId, $jcf962, $fromIndex, $toIndex) {
            foreach (self::MOVES as $subsId => $codes) {
                $fromCode = $codes[$fromIndex];
                $toCode = $codes[$toIndex];

                $codeTaken = DB::table('inspection_reports')
                    ->where('job_request_id', $toId)
                    ->where('code', $toCode)
                    ->exists();
                if ($codeTaken) {
                    continue;
                }

                $moved = DB::table('inspection_reports')
                    ->where('reportable_type', self::TYPE)
                    ->where('reportable_id', $subsId)
                    ->where('job_request_id', $fromId)
                    ->where('code', $fromCode)
                    ->update(['job_request_id' => $toId, 'code' => $toCode]);

                if ($moved) {
                    // The Subs Dimensional row itself stays on 026-962 both ways.
                    DB::table('subs_dimensionals')
                        ->where('id', $subsId)
                        ->where('job_request_id', $jcf962)
                        ->update(['code' => $toCode]);
                }
            }
        });
    }
};
