<?php

namespace Tests\Fixtures;

use App\Models\Inspection\InspectionReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Minimal rows shared by the feature tests; every test rolls its rows back. */
trait CreatesRigData
{
    protected function createUser(string $name, bool $superAdmin = true): User
    {
        $employeeId = DB::table('employees')->insertGetId([
            'name' => $name,
            'email' => Str::uuid() . '@example.test',
            'is_assistant' => 0,
        ]);
        $userId = DB::table('users')->insertGetId([
            'employee_id' => $employeeId,
            'password' => 'not-a-login',
            'is_super_admin' => $superAdmin ? 1 : 0,
            'is_active' => 1,
        ]);

        return User::findOrFail($userId);
    }

    protected function createJobRequest(int $userId, ?string $code = null): int
    {
        $clientId = DB::table('clients')->insertGetId(['name' => 'Test Client', 'code' => 'TC']);
        $jobRequestId = DB::table('job_requests')->insertGetId([
            'code' => $code ?: 'T-' . Str::random(8),
            'client_id' => $clientId,
            'user_id' => $userId,
            'deploc' => 'Rig 1',
            'created_at' => now(),
        ]);
        DB::table('jcf_statuses')->insert(['job_request_id' => $jobRequestId, 'status' => 1]);

        return $jobRequestId;
    }

    /** A reportable row with its inspection report. */
    protected function createReport(string $class, int $jobRequestId, string $code, int $userId, ?int $approvedBy = null, array $columns = [])
    {
        $table = (new $class())->getTable();
        // the lists read these JSON columns
        foreach (['inspection_data' => '{"pipe_status":[]}', 'ldr_8' => '[]', 'standards' => '[]'] as $column => $json) {
            if (Schema::hasColumn($table, $column)) {
                $columns += [$column => $json];
            }
        }
        $id = DB::table($table)->insertGetId($columns + [
            'job_request_id' => $jobRequestId,
            'code' => $code,
            'created_at' => now(),
        ]);
        InspectionReport::create([
            'job_request_id' => $jobRequestId,
            'code' => $code,
            'status' => 1,
            'user_id' => $userId,
            'user_id_approved' => $approvedBy,
            'reportable_id' => $id,
            'reportable_type' => $class,
            'sync' => 1,
        ]);

        return $class::findOrFail($id);
    }
}
