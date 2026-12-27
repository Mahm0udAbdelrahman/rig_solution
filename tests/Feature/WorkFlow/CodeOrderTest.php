<?php

namespace Tests\Feature\WorkFlow;

use App\Models\Inspection\Lifting\Lregister;
use App\Models\Inspection\Ndt\Nregister;
use App\Models\Persons\Client;
use App\Support\CodeOrder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Inspection\ReportRevisionTest;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

/** Serials above 999 rank above 999 in the lists. */
class CodeOrderTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private const SERIALS = ['099-999', '099-1000', '099-101', '098-1200', '099-1001'];
    private const NEWEST_FIRST = ['099-1001', '099-1000', '099-999', '099-101', '098-1200'];

    private $user;
    private array $jobs = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = $this->createUser('List Reader');
        foreach (self::SERIALS as $code) {
            $this->jobs[$code] = $this->createJobRequest($this->user->id, $code);
        }
        $this->actingAs($this->user);
    }

    private function listed(string $route, string $column, string $direction, array $query = []): array
    {
        $this->app->forgetInstance('datatables.request'); // kept from the previous request of the test
        $response = $this->getJson(route($route, $query + [
            'draw' => 1, 'start' => 0, 'length' => -1,
            'columns' => [['data' => $column, 'name' => $column, 'searchable' => 'true', 'orderable' => 'true', 'search' => ['value' => '']]],
            'order' => [['column' => 0, 'dir' => $direction]],
        ]))->assertOk();
        $this->assertNull($response->json('error'), (string) $response->json('error'));

        $codes = [];
        foreach ($response->json('data') as $row) {
            if (preg_match('/09[89]-\d+/', strip_tags((string) $row[$column]), $match)) {
                $codes[] = $match[0];
            }
        }

        return $codes;
    }

    private function assertListOrder(string $route, string $column, array $query = []): void
    {
        $this->assertSame(self::NEWEST_FIRST, $this->listed($route, $column, 'desc', $query));
        $this->assertSame(array_reverse(self::NEWEST_FIRST), $this->listed($route, $column, 'asc', $query));
    }

    public function test_the_jcf_list(): void
    {
        $this->assertListOrder('getDataForDataTable.jobRequest', 'code');
    }

    public static function documentProvider(): array
    {
        $rows = ['items' => '[]', 'terms' => '[]'];

        return [
            'quotation' => ['qutations', 'Q-', 'getDataForDataTable.qutation', $rows + ['subject' => 's', 'payment_method' => '[]', 'type' => 'USD']],
            'packing slip' => ['packing_slips', 'P.S-', 'getDataForDataTable.packingSlip', ['items' => '[]']],
            'service ticket' => ['service_tickets', 'S.T-', 'getDataForDataTable.serviceTicket', ['services' => '[]', 'location' => 'Rig 1']],
            'invoice' => ['invoices', 'INV-', 'getDataForDataTable.invoice', $rows + ['sub_total' => 1, 'total' => 1, 'type' => 'USD', 'invoice_company_type' => 'LTD'], ['invoice_company_type' => 'LTD']],
            'payment' => ['payments', 'PAY-', 'getDataForDataTable.payment', []],
            'inventory' => ['inventories', 'STK-', 'getDataForDataTable.inventory', []],
        ];
    }

    /** @dataProvider documentProvider */
    public function test_document_lists(string $table, string $prefix, string $route, array $columns, array $query = []): void
    {
        foreach ($this->jobs as $code => $jobRequestId) {
            DB::table($table)->insert($columns + ['code' => $prefix . $code, 'job_request_id' => $jobRequestId, 'user_id' => $this->user->id, 'created_at' => now()]);
        }

        $this->assertListOrder($route, 'code', $query);
        $this->assertListOrder($route, 'job_request_code', $query);
    }

    public static function inspectionProvider(): array
    {
        return ReportRevisionTest::listProvider() + [
            'Lregister' => ['getDataForDataTable.lregister', Lregister::class],
            'Nregister' => ['getDataForDataTable.nregister', Nregister::class],
        ];
    }

    /** @dataProvider inspectionProvider */
    public function test_inspection_lists_start_with_the_newest_jcf(string $route, string $class): void
    {
        foreach ($this->jobs as $jobRequestId) {
            $this->createReport($class, $jobRequestId, '001', $this->user->id);
        }

        // these lists name the column report_code
        $column = in_array(class_basename($class), ['Crane', 'Forklift', 'OverheadCrane', 'WitnessHydro'], true) ? 'report_code' : 'code';
        $this->assertSame(self::NEWEST_FIRST, $this->listed($route, $column, 'desc'));
    }

    public function test_the_customer_portal(): void
    {
        $clientId = DB::table('job_requests')->where('id', $this->jobs['099-999'])->value('client_id');
        DB::table('job_requests')->whereIn('id', $this->jobs)->update(['client_id' => $clientId]);
        Storage::fake('public');
        foreach ($this->jobs as $code => $jobRequestId) {
            $this->createReport(Nregister::class, $jobRequestId, '001', $this->user->id, $this->user->id);
            Storage::disk('public')->put('pdf/inspection/ndt/nregister/' . $code . '/001.pdf', 'pdf'); // only reports with a PDF are listed
        }
        DB::table('inspection_reports')->whereIn('job_request_id', $this->jobs)->update(['publish' => $this->user->id]);
        $this->actingAs(Client::findOrFail($clientId), 'customer');

        foreach (['desc' => self::NEWEST_FIRST, 'asc' => array_reverse(self::NEWEST_FIRST)] as $direction => $expected) {
            $rows = $this->get(route('customer.reports', ['sort_by' => 'report_no', 'sort_direction' => $direction]))->assertOk()->viewData('report_rows');
            $this->assertSame($expected, collect($rows->items())->map(fn ($row) => str_replace('/001', '', $row['report_no']))->all());
        }
    }

    public function test_report_numbers_inside_a_jcf(): void
    {
        foreach (['999', '1000', '002'] as $code) {
            DB::table('inspection_reports')->insert([
                'job_request_id' => $this->jobs['099-999'], 'code' => $code, 'status' => 1, 'user_id' => $this->user->id,
                'reportable_id' => 0, 'reportable_type' => 'CodeOrderTest',
            ]);
        }

        $codes = DB::table('inspection_reports')->where('reportable_type', 'CodeOrderTest')
            ->orderByRaw(CodeOrder::reportNumberSql('code', 'desc'))->pluck('code')->all();
        $this->assertSame(['1000', '999', '002'], $codes);
    }
}
