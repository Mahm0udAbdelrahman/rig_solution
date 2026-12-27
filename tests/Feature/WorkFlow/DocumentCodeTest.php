<?php

namespace Tests\Feature\WorkFlow;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

/** New documents take the highest number of the year plus one, also after 999. */
class DocumentCodeTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $this->user = $this->createUser('Doc Creator');
        $this->actingAs($this->user);
        $this->travelTo('2036-06-01'); // a year without documents
    }

    public static function documentProvider(): array
    {
        return [
            'invoice' => ['invoices', 'invoice.store', 'INV-', ['invoice_company_type' => 'RSE']],
            'packing slip' => ['packing_slips', 'packingSlip.store', 'P.S-', []],
            'service ticket' => ['service_tickets', 'serviceTicket.store', 'S.T-', []],
        ];
    }

    private function store(string $table, string $route, array $extra = []): string
    {
        $jobRequestId = $this->createJobRequest($this->user->id);
        $this->postJson(route($route), $extra + [
            'csd' => $jobRequestId, 'items' => [], 'payments' => [], 'services' => [], 'type' => 'USD', 'location' => 'Rig 1',
            'subtotal' => 100, 'from' => '01-06-2036', 'to' => '02-06-2036', 'date' => '01-06-2036',
        ])->assertSuccessful();

        return (string) DB::table($table)->where('job_request_id', $jobRequestId)->value('code');
    }

    /** @dataProvider documentProvider */
    public function test_numbers_go_on_after_999(string $table, string $route, string $prefix, array $columns): void
    {
        $this->assertSame($prefix . '036-001', $this->store($table, $route));
        $this->assertSame($prefix . '036-002', $this->store($table, $route));

        DB::table($table)->insert($columns + ['code' => $prefix . '036-999', 'job_request_id' => $this->createJobRequest($this->user->id)]
            + ($table === 'invoices' ? ['items' => '[]', 'terms' => '[]', 'sub_total' => 1, 'total' => 1, 'type' => 'USD', 'user_id' => $this->user->id] : []));
        $this->assertSame($prefix . '036-1000', $this->store($table, $route));
        $this->assertSame($prefix . '036-1001', $this->store($table, $route));
        $this->assertSame($prefix . '036-1002', $this->store($table, $route));

        $this->travelTo('2037-01-01');
        $this->assertSame($prefix . '037-001', $this->store($table, $route));
    }

    public function test_each_invoice_company_has_its_own_numbers(): void
    {
        $this->assertSame('INV-036-001', $this->store('invoices', 'invoice.store', ['invoice_company_type' => 'RSE']));
        $this->assertSame('INV-036-002', $this->store('invoices', 'invoice.store', ['invoice_company_type' => 'RSE']));
        $this->assertSame('INV-036-001', $this->store('invoices', 'invoice.store', ['invoice_company_type' => 'LTD']));
    }
}
