<?php

namespace Tests\Feature\WorkFlow;

use App\Models\WorkFlow\QuotationTemplate;
use App\Models\WorkFlow\Qutation;
use App\Models\WorkFlow\WorkFlowRevision;
use App\Support\QuotationContent;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

class QuotationTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private int $jobRequestId;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $user = $this->createUser('Quote Maker');
        $this->jobRequestId = $this->createJobRequest($user->id);
        $this->actingAs($user);
    }

    private function fields(array $overrides = []): array
    {
        return $overrides + [
            'csd' => $this->jobRequestId, 'kind' => 'inspection', 'type' => 'USD', 'subject' => 'RFQ - NDT', 'creation_date' => '15-12-2026',
            'validity' => '22-12-2026', 'deliverydate' => '20-12-2026', 'deliverylocation' => 'Rig 1',
            'items' => json_encode([
                ['icode' => '1.1', 'idesc' => "Crane check\nwith load", 'pquantity' => '2', 'price' => '10.5', 'iper' => 'lump sum', 'pamount' => '', 'section' => 'Lifting services'],
                ['icode' => '1.2', 'idesc' => '', 'pquantity' => '1', 'price' => '', 'iper' => 'null', 'pamount' => '', 'section' => 'Lifting services'],
                ['icode' => '2.1', 'idesc' => '', 'pquantity' => '1', 'price' => '', 'iper' => 'null', 'pamount' => '', 'section' => 'Empty table'],
                ['icode' => 'X-9', 'idesc' => 'Water Bag', 'pquantity' => '1', 'price' => '', 'iper' => 'ton/day', 'pamount' => '', 'section' => 'Load test'],
            ]),
            'terms' => json_encode([
                ['conditionname' => '1.1', 'conditiondesc' => 'Edited condition', 'section' => '1.0 Memorandum'],
                ['conditionname' => '2.1', 'conditiondesc' => '', 'section' => '2.0 Emptied heading'],
            ]),
            'payments' => json_encode([['methodname' => '1', 'methoddesc' => 'Within 30 days']]),
        ];
    }

    private function store(array $overrides = []): Qutation
    {
        $this->postJson(route('qutation.store'), $this->fields($overrides))->assertOk()->assertJsonStructure(['success']);

        return Qutation::where('job_request_id', $this->jobRequestId)->firstOrFail();
    }

    public function test_a_quotation_prints_its_own_tables_and_no_empty_one(): void
    {
        $quotation = $this->store();

        $items = json_decode($quotation->items, true);
        $this->assertSame(['1.1', 'X-9'], array_column($items, 'icode'));
        $this->assertSame('21.00', $items[0]['pamount']);
        $this->assertStringStartsWith('Q-' . substr(date('Y'), 1) . '-', $quotation->code);

        $this->get(route('qutation.show', $quotation->id))->assertOk()
            ->assertSeeInOrder(['RFQ - NDT', $quotation->code, 'December 15, 2026', 'December 22, 2026', 'RS-IMS-P15-F04A',
                '1.0 Lifting services', 'Crane check', 'Lump Sum', '21.00', '2.0 Load test', 'X-9', 'Water Bag', 'Ton/day',
                '1.0 Memorandum', 'Edited condition', 'Within 30 days', 'Authorization and Approval'])
            ->assertDontSee('Empty table')->assertDontSee('Emptied heading');
    }

    public function test_the_number_follows_the_last_one_of_the_year(): void
    {
        $prefix = 'Q-' . substr(date('Y'), 1) . '-';
        DB::table('qutations')->where('code', 'like', $prefix . '%')->delete();
        foreach ([$prefix . '007', $prefix . '1000', 'QUT-OLD', 'Q-020-2000'] as $code) {
            DB::table('qutations')->insert(['code' => $code, 'job_request_id' => $this->createJobRequest(auth()->id()), 'user_id' => auth()->id()]);
        }

        $this->assertSame($prefix . '1001', $this->store()->code);
    }

    public function test_the_delivery_promise_can_be_text_or_a_date(): void
    {
        $quotation = $this->store(['deliverydate' => '2 weeks after PO']);
        $edit = route('qutation.qutationWithJobRequestEdit', $this->jobRequestId);
        $this->assertSame('2 weeks after PO', $quotation->delivery);
        $this->get(route('qutation.show', $quotation->id))->assertOk()->assertSee('2 weeks after PO');
        $this->get($edit)->assertOk()->assertSee('2 weeks after PO');
        $this->get(route('jobRequest.overview', $this->jobRequestId))->assertOk()->assertSee('2 weeks after PO');

        $this->putJson(route('qutation.update', $quotation->id), $this->fields())->assertOk();
        $this->assertSame('2026-12-20', $quotation->fresh()->delivery);
        $this->get(route('qutation.show', $quotation->id))->assertOk()->assertSee('20-12-2026');
        $this->get($edit)->assertOk()->assertSee('value="20-12-2026"', false);

        $this->assertSame('', (new Qutation(['delivery' => '0000-00-00']))->deliveryText());
    }

    public function test_the_forms_count_their_revisions_from_zero(): void
    {
        $quotation = $this->store();
        $this->get(route('qutation.show', $quotation->id))->assertOk()->assertSee('REV 00')->assertDontSee('REV1');

        Storage::disk('public')->put("pdf/workflow/quotation/{$quotation->code}.pdf", 'issued');
        $this->putJson(route('qutation.update', $quotation->id), $this->fields(['subject' => 'Changed']))->assertOk();

        $this->get(route('qutation.show', $quotation->id))->assertOk()->assertSee($quotation->code . ' - REV 01')->assertDontSee('REV2');
        $this->get(route('qutation.show', [$quotation->id, 'rev' => 1]))->assertOk()->assertSee($quotation->code . ' - REV 00')->assertSee('RFQ - NDT');
    }

    public function test_the_calibration_form_has_its_own_footer(): void
    {
        $quotation = $this->store(['kind' => 'calibration']);

        $this->get(route('qutation.show', $quotation->id))->assertOk()->assertSee('RS-IMS-P15-F04B')->assertDontSee('RS-IMS-P15-F04A');
    }

    public function test_a_new_quotation_starts_with_the_standards_that_can_be_edited(): void
    {
        $create = route('qutation.qutationWithJobRequest', $this->jobRequestId);
        $this->get($create)->assertOk()->assertSee('Heavy Weight Drill Pipe Inspection')->assertSee('Personnel will be certified');

        $this->get(route('quotation-standards.edit', 'inspection'))->assertOk()->assertSee('Personnel will be certified');
        $this->postJson(route('quotation-standards.update', 'inspection'), [
            'items' => json_encode([['icode' => '1.1', 'idesc' => 'Our new service', 'pquantity' => '1', 'iper' => 'day', 'section' => 'Ours']]),
            'terms' => json_encode([['conditionname' => '1', 'conditiondesc' => 'Our new condition', 'section' => '1.0 Ours']]),
            'payments' => '[]',
        ])->assertOk();

        $this->assertSame('Our new service', QuotationTemplate::content('inspection')['items'][0]['idesc']);
        $this->assertSame([], QuotationTemplate::content('inspection')['payments']);
        $this->assertNotEmpty(QuotationTemplate::content('calibration')['terms']);
        $this->get($create)->assertOk()->assertSee('Our new condition')->assertDontSee('Personnel will be certified');
    }

    public function test_the_standards_have_the_drill_pipe_tables_and_real_tick_boxes(): void
    {
        $inspection = QuotationTemplate::content('inspection')['items'];
        $this->assertSame(['1.1', '1.2', '2.1', '3.1'], array_slice(array_column($inspection, 'icode'), 0, 4));
        $this->assertStringContainsString('Drill Pipe Inspection', $inspection[0]['section']);
        $this->assertStringContainsString('Drill Collar', $inspection[2]['section']);

        $terms = array_column(QuotationTemplate::content('calibration')['terms'], 'conditiondesc');
        $this->assertStringStartsWith('Product/Services Required:      ☐ Calibration/Test      ☐ Maintenance      ☐ Both', $terms[1]);
        $this->assertStringContainsString('☐ Specification/Standard', $terms[3]);

        // spaces typed between the options are kept
        $wide = json_encode([['conditionname' => '1', 'conditiondesc' => 'A          ☐ B', 'section' => 'X']]);
        $this->assertSame('A          ☐ B', QuotationContent::terms($wide)[0]['conditiondesc']);
    }

    public function test_the_standards_need_the_general_info_permission(): void
    {
        $this->actingAs($this->createUser('No Rights', false));

        $this->get(route('quotation-standards.edit'))->assertForbidden();
        $this->postJson(route('quotation-standards.update', 'inspection'), ['items' => '[]'])->assertForbidden();
    }

    public function test_every_standard_is_kept_by_a_save(): void
    {
        foreach (QuotationTemplate::allContent() as $kind => $content) {
            $this->assertCount(count($content['items']), QuotationContent::items(json_encode($content['items'])), $kind);
            $this->assertCount(count($content['terms']), QuotationContent::terms(json_encode($content['terms'])), $kind);
            $this->assertCount(2, $content['payments'], $kind);
            foreach ($content['items'] as $item) {
                $this->assertContains($item['iper'], QuotationContent::UNITS);
            }
        }
    }

    public function test_a_quotation_made_before_the_new_design_opens_and_saves_without_a_new_revision(): void
    {
        $old = [
            'items' => json_encode([['icode' => null, 'idesc' => "Old service\r\nline two", 'pquantity' => '3', 'price' => '100', 'iper' => 'day', 'pamount' => '250']]),
            'terms' => json_encode([['conditionname' => 'Delivery', 'conditiondesc' => 'Old term']]),
            'payment_method' => json_encode([['methodname' => 'Cash', 'methoddesc' => 'Old payment']]),
        ];
        $id = DB::table('qutations')->insertGetId($old + ['job_request_id' => $this->jobRequestId, 'code' => 'Q-T-OLD', 'user_id' => auth()->id(),
            'subject' => 'Old', 'type' => 'EGP', 'location' => 'Rig 1', 'delivery' => '2025-01-02', 'creation_date' => '01-01-2025', 'created_at' => now()]);
        Storage::disk('public')->put('pdf/workflow/quotation/Q-T-OLD.pdf', 'issued');

        $this->get(route('qutation.show', $id))->assertOk()
            ->assertSeeInOrder(['RSE-GF-02', 'Services', 'Old service', '250', 'General Terms', 'Old term', 'Old payment']);
        $this->get(route('qutation.qutationWithJobRequestEdit', $this->jobRequestId))->assertOk()->assertSee('Old service')->assertSee('As it was');

        // what the form sends when nothing was changed (a browser sends the line end as LF in JSON)
        $rows = fn (string $json): string => json_encode(array_map(fn ($row) => array_map(fn ($value) => str_replace("\r\n", "\n", (string) $value), $row), json_decode($json, true)));
        $this->putJson(route('qutation.update', $id), [
            'kind' => '', 'validity' => '', 'type' => 'EGP', 'subject' => 'Old', 'creation_date' => '01-01-2025', 'deliverydate' => '02-01-2025', 'deliverylocation' => 'Rig 1',
            'items' => $rows($old['items']), 'terms' => $rows($old['terms']), 'payments' => $rows($old['payment_method']),
        ])->assertOk();

        $this->assertSame(0, WorkFlowRevision::where('document_type', Qutation::class)->where('document_id', $id)->count());
        $this->assertSame($old['items'], Qutation::find($id)->items);
    }

    public function test_an_invoice_made_from_a_quotation_keeps_its_units(): void
    {
        $this->store();

        $this->get(route('invoice.invoiceWithJobRequestNew', $this->jobRequestId))->assertOk()
            ->assertSee('<option selected value="lump sum">Lump Sum</option>', false)
            ->assertSee('Crane check');
    }

    /** @dataProvider removedParts */
    public function test_any_part_can_be_removed(array $removed): void
    {
        $quotation = $this->store();
        Storage::disk('public')->put("pdf/workflow/quotation/{$quotation->code}.pdf", 'issued');

        $this->putJson(route('qutation.update', $quotation->id), $this->fields(array_fill_keys($removed, '[]')))->assertOk();

        foreach ([
            route('qutation.show', $quotation->id),
            route('qutation.show', [$quotation->id, 'rev' => 1]),
            route('qutation.qutationWithJobRequestEdit', $this->jobRequestId),
            route('invoice.invoiceWithJobRequestNew', $this->jobRequestId),
            route('getDataForDataTable.qutation'),
        ] as $url) {
            $response = $this->get($url);
            $this->assertSame(200, $response->status(), $url . ' ' . optional($response->exception)->getMessage());
        }

        $this->postJson(route('quotation-standards.update', 'inspection'), array_fill_keys($removed, '[]') + $this->fields())->assertOk();
        $this->get(route('quotation-standards.edit', 'inspection'))->assertOk();
        $this->deleteJson(route('qutation.destroy', $quotation->id))->assertSuccessful();
    }

    public static function removedParts(): array
    {
        return [
            'terms' => [['terms']],
            'services' => [['items']],
            'payments' => [['payments']],
            'everything' => [['items', 'terms', 'payments']],
        ];
    }
}
