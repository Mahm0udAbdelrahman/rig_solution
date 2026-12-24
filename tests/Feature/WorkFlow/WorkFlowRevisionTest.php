<?php

namespace Tests\Feature\WorkFlow;

use App\Models\WorkFlow\Invoice;
use App\Models\WorkFlow\JobRequest;
use App\Models\WorkFlow\PackingSlip;
use App\Models\WorkFlow\Qutation;
use App\Models\WorkFlow\ServiceTicket;
use App\Models\WorkFlow\WorkFlowRevision;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

class WorkFlowRevisionTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private $creator;
    private $editor;
    private int $jobRequestId;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $this->creator = $this->createUser('Doc Creator');
        $this->editor = $this->createUser('Doc Editor');
        $this->jobRequestId = $this->createJobRequest($this->creator->id);
        $this->actingAs($this->editor);
    }

    private function createDocument(string $class, string $code)
    {
        $base = ['job_request_id' => $this->jobRequestId, 'code' => $code, 'user_id' => $this->creator->id];
        $columns = [
            Qutation::class => ['subject' => 'first text', 'items' => '[]', 'terms' => '[]', 'payment_method' => '[]', 'type' => 'USD'],
            PackingSlip::class => ['notice' => 'first text', 'items' => '[]'],
            ServiceTicket::class => ['notice' => 'first text', 'services' => '[]', 'location' => 'Rig 1'],
            Invoice::class => ['cpo' => 'first text', 'items' => '[]', 'terms' => '[]', 'sub_total' => 100, 'total' => 100, 'type' => 'USD', 'invoice_company_type' => 'LTD'],
        ][$class];

        return $class::findOrFail($class::create($base + $columns)->id);
    }

    private function editFields(string $text): array
    {
        return [
            'csd' => $this->jobRequestId, 'subject' => $text, 'notice' => $text, 'descTextarea' => $text, 'cpo' => $text,
            'items' => [], 'terms' => [], 'payments' => [], 'type' => 'USD', 'location' => 'Rig 1', 'subtotal' => 100,
            'date' => now()->format('d-m-Y'),
        ];
    }

    public static function documentProvider(): array
    {
        return [
            'quotation' => [Qutation::class, 'qutation', 'pdf/workflow/quotation'],
            'packing slip' => [PackingSlip::class, 'packingSlip', 'pdf/workflow/packingslip'],
            'service ticket' => [ServiceTicket::class, 'serviceTicket', 'pdf/workflow/serviceticket'],
            'invoice' => [Invoice::class, 'invoice', 'pdf/workflow/invoice/LTD'],
        ];
    }

    /** @dataProvider documentProvider */
    public function test_editing_an_issued_document_keeps_the_issued_version(string $class, string $route, string $folder): void
    {
        $document = $this->createDocument($class, 'DOC-T-001');

        // not issued yet: corrected in place
        $this->putJson(route("$route.update", $document->id), $this->editFields('second text'))->assertOk();
        $this->assertSame(0, WorkFlowRevision::where('document_type', $class)->where('document_id', $document->id)->count());
        $this->get(route("$route.show", $document->id))->assertOk()->assertSee('second text')->assertDontSee('REV1');

        // issued (PDF uploaded), then edited
        Storage::disk('public')->put("$folder/DOC-T-001.pdf", 'issued pdf');
        $this->putJson(route("$route.update", $document->id), $this->editFields('third text'))->assertOk();

        $this->get(route("$route.show", $document->id))->assertOk()
            ->assertSee('third text')->assertSee('DOC-T-001 - REV2')->assertSee('BY: Doc Creator')->assertSee('BY: Doc Editor');
        $this->get(route("$route.show", [$document->id, 'rev' => 1]))->assertOk()
            ->assertSee('second text')->assertDontSee('third text')->assertSee('DOC-T-001 - REV1')
            ->assertDontSee('id="uploadpdf"', false);
        $this->get(route("$route.show", [$document->id, 'rev' => 9]))->assertNotFound();

        // the PDF belongs to the issued version; the new one needs its own
        Storage::disk('public')->assertExists("$folder/DOC-T-001-REV1.pdf");
        Storage::disk('public')->assertMissing("$folder/DOC-T-001.pdf");
        $this->assertSame(1, $class::where('code', 'DOC-T-001')->count());

        // saving without a change is not a revision
        Storage::disk('public')->put("$folder/DOC-T-001.pdf", 'second pdf');
        $this->putJson(route("$route.update", $document->id), $this->editFields('third text'))->assertOk();
        $this->assertSame(1, WorkFlowRevision::where('document_type', $class)->where('document_id', $document->id)->count());
    }

    /** @dataProvider documentProvider */
    public function test_a_document_saved_without_rows_still_opens(string $class, string $route, string $folder): void
    {
        $document = $this->createDocument($class, 'DOC-T-005');
        $fields = $this->editFields('no rows');
        unset($fields['items'], $fields['terms'], $fields['payments']);

        $this->putJson(route("$route.update", $document->id), $fields)->assertOk();
        $this->get(route("$route.show", $document->id))->assertOk()->assertSee('no rows');

        // rows saved as null before this was handled
        $columns = array_intersect(['items', 'terms', 'payment_method', 'services'], array_keys($document->getAttributes()));
        DB::table($document->getTable())->where('id', $document->id)->update(array_fill_keys($columns, 'null'));
        $this->get(route("$route.show", $document->id))->assertOk();
    }

    public function test_an_approved_quotation_needs_a_new_approval_after_an_edit(): void
    {
        $quotation = $this->createDocument(Qutation::class, 'DOC-T-002');
        DB::table('qutations')->where('id', $quotation->id)->update(['user_id_approved' => $this->creator->id]);

        $this->putJson(route('qutation.update', $quotation->id), $this->editFields('changed'))->assertOk();

        $this->assertNull($quotation->fresh()->user_id_approved);
        $this->get(route('qutation.show', $quotation->id))->assertSee('Approve This Quotation');
        $this->get(route('qutation.show', [$quotation->id, 'rev' => 1]))->assertOk()->assertDontSee('Approve This Quotation');
    }

    public function test_every_document_prints_its_footer_values(): void
    {
        DB::table('job_requests')->where('id', $this->jobRequestId)
            ->update(array_fill_keys(['contactway', 'work_location', 'managers', 'specification', 'tools'], '[]'));
        $urls = [JobRequest::class => route('jobRequest.show', $this->jobRequestId)];
        foreach (self::documentProvider() as [$class, $route]) {
            $urls[$class] = route("$route.show", $this->createDocument($class, 'DOC-T-006')->id);
        }

        foreach ($urls as $class => $url) {
            DB::table('footer_values')->where('related_inspection', $class)->delete();
            $this->get($url)->assertOk()->assertSeeInOrder(['Form No', 'RSE-GF-0', 'Issue No', 'Issue Date', 'Nov 2021', 'Revision No', 'Revision Date', 'Page No.', '1 of 1']);

            DB::table('footer_values')->insert([
                'related_inspection' => $class, 'name' => 'x', 'form_no' => 'FORM-9', 'issue_no' => '77',
                'issue_date' => '1-Jan-2022', 'revision_no' => '88', 'revision_date' => '01-Aug-2026',
            ]);
            $this->get($url)->assertOk()->assertSeeInOrder(['Form No', 'FORM-9', 'Issue No', '77', 'Issue Date', '1-Jan-2022', 'Revision No', '88', 'Revision Date', '01-Aug-2026', 'Page No.', '1 of 1']);
        }
    }

    /** @dataProvider documentProvider */
    public function test_a_jcf_does_not_get_a_second_document(string $class, string $route, string $folder): void
    {
        $document = $this->createDocument($class, 'DOC-T-003');
        $fields = $this->editFields('again') + ['invoice_company_type' => 'LTD'];

        $this->postJson(route("$route.store"), $fields)->assertStatus(422)->assertSee('DOC-T-003');
        $this->assertSame(1, $class::where('job_request_id', $this->jobRequestId)->count());

        $createRoute = "$route.{$route}WithJobRequest" . ($class === Invoice::class ? 'New' : '');
        $this->get(route($createRoute, ['jobRequest' => $this->jobRequestId, 'invoice_company_type' => 'LTD']))
            ->assertRedirect(route("$route.show", $document->id));
    }

    public function test_deleting_a_document_removes_its_revisions(): void
    {
        $slip = $this->createDocument(PackingSlip::class, 'DOC-T-004');
        Storage::disk('public')->put('pdf/workflow/packingslip/DOC-T-004.pdf', 'pdf');
        $this->putJson(route('packingSlip.update', $slip->id), $this->editFields('changed'))->assertOk();

        $this->deleteJson(route('packingSlip.destroy', $slip->id))->assertOk();

        $this->assertSame(0, WorkFlowRevision::where('document_id', $slip->id)->where('document_type', PackingSlip::class)->count());
        Storage::disk('public')->assertMissing('pdf/workflow/packingslip/DOC-T-004-REV1.pdf');
    }
}
