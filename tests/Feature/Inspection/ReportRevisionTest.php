<?php

namespace Tests\Feature\Inspection;

use App\Models\Inspection\Calibration\CalibrationWeightIndicator;
use App\Models\Inspection\InspectionReport;
use App\Models\Inspection\Lifting\Crane;
use App\Models\Inspection\Lifting\Forklift;
use App\Models\Inspection\Lifting\Forklift2;
use App\Models\Inspection\Lifting\Lregister;
use App\Models\Inspection\Lifting\OverheadCrane;
use App\Models\Inspection\Lifting\OverheadCrane2;
use App\Models\Inspection\Ndt\DrawingInspection;
use App\Models\Inspection\Ndt\Mpipt;
use App\Models\Inspection\Ndt\Nregister;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

class ReportRevisionTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private $creator;
    private $editor;
    private int $jobRequestId;

    protected function tearDown(): void
    {
        // the test client does not send the exported workbooks, so they are not removed after sending
        array_map('unlink', glob(storage_path('app/tmp/xlsx_*.xlsx')) ?: []);
        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        $this->creator = $this->createUser('Report Creator');
        $this->editor = $this->createUser('Report Editor');
        $this->jobRequestId = $this->createJobRequest($this->creator->id);
        $this->actingAs($this->editor);
    }

    /** Rows of this test's JCF listed for a filter, keyed by report row id (taken from the Duplicate button of the row). */
    private function listed(string $route, string $class, string $preset): array
    {
        $response = $this->getJson(route($route, ['smart_preset' => $preset, 'length' => -1, 'draw' => 1, 'start' => 0]))->assertOk();
        $this->assertNull($response->json('error'), (string) $response->json('error'));

        $rows = [];
        foreach ($response->json('data') as $row) {
            $this->assertSame(1, preg_match('/data-id="(\d+)" class="[^"]*duplicate"/', $row['action'], $match));
            $report = InspectionReport::find((int) $match[1]);
            if ($report && (int) $report->job_request_id === $this->jobRequestId) {
                $rows[(int) $report->reportable_id] = $row;
            }
        }

        return $rows;
    }

    public static function listProvider(): array
    {
        $types = [
            'Calibration' => ['BreathingValve', 'Coil', 'ControlValve', 'PressureGauge', 'PressureTest', 'ReliefValve', 'SlewBend', 'Torque',
                'UltrasonicFlawDetector', 'UtThickness', 'UvLamp', 'VacuumGauge', 'WeightIndicator', 'Yoke'],
            'DropObject' => ['DropObject'],
            'Lifting' => ['Crane', 'Defect', 'Forklift', 'OverheadCrane', 'ThroughExamination'],
            'Ndt' => ['Attached', 'High2Pressure', 'High3Pressure', 'HighPressure', 'Mpipt', 'Summary', 'TreatingIron', 'Ultrasonic', 'Visual', 'WitnessHydro'],
            'Tubular' => ['DrillCollar', 'DrillPipe', 'HeavyWeightPipe', 'LinkInspection', 'Pbl', 'PipesSummaryReport', 'ReamerInspection',
                'StabilizerInspection', 'SubsDimensional', 'TubingCasing', 'TubingString'],
        ];
        $routes = ['CalibrationUltrasonicFlawDetector' => 'calibrationFlawDetector', 'PipesSummaryReport' => 'pipesSummaryReports'];

        $cases = [];
        foreach ($types as $section => $names) {
            foreach ($names as $name) {
                $name = $section === 'Calibration' ? 'Calibration' . $name : $name;
                $cases[$name] = [
                    'getDataForDataTable.' . ($routes[$name] ?? lcfirst($name)),
                    'App\\Models\\Inspection\\' . $section . '\\' . $name,
                ];
            }
        }

        return $cases;
    }

    /** @dataProvider listProvider */
    public function test_a_report_number_is_listed_once_by_its_latest_rev(string $route, string $class): void
    {
        $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $this->createReport($class, $this->jobRequestId, '001', $this->creator->id);
        $latest = $this->createReport($class, $this->jobRequestId, '001', $this->creator->id);

        $this->assertSame([], array_keys($this->listed($route, $class, 'approved')));
        $this->assertSame([$latest->id], array_keys($this->listed($route, $class, 'need_approve')));
        $this->assertSame([$latest->id], array_keys($this->listed($route, $class, '')));

        InspectionReport::where('reportable_type', $class)->where('reportable_id', $latest->id)
            ->update(['user_id_approved' => $this->editor->id]);

        $this->assertSame([$latest->id], array_keys($this->listed($route, $class, 'approved')));
        $this->assertSame([], array_keys($this->listed($route, $class, 'need_approve')));
    }

    /** @dataProvider listProvider */
    public function test_every_clone_waiting_for_publish_is_listed_without_an_edit_button(string $route, string $class): void
    {
        $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $first = $this->createReport($class, $this->jobRequestId, '001 - Duplicated', $this->creator->id);
        $second = $this->createReport($class, $this->jobRequestId, '001 - Duplicated', $this->creator->id);

        $rows = $this->listed($route, $class, 'need_publish');
        $this->assertEqualsCanonicalizing([$first->id, $second->id], array_keys($rows));
        foreach ($rows as $row) {
            $this->assertStringContainsString('Publish', $row['action']);
            $this->assertStringNotContainsString('la-pencil', $row['action']);
        }
    }

    public function test_counts_do_not_count_every_rev(): void
    {
        $before = InspectionReport::where('reportable_type', Crane::class)->latestRevision()->count();
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id);
        $this->createReport(Crane::class, $this->jobRequestId, '002', $this->creator->id);

        $this->assertSame($before + 2, InspectionReport::where('reportable_type', Crane::class)->latestRevision()->count());
        $this->get(route('crane.index'))->assertOk()->assertViewHas('cranes', $before + 2);
    }

    public function test_the_published_rev_stays_on_the_customer_side_while_a_new_one_waits(): void
    {
        $published = $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        InspectionReport::where('reportable_id', $published->id)->where('reportable_type', Crane::class)->toBase()->update(['publish' => 1]);
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id);

        $ids = InspectionReport::where('job_request_id', $this->jobRequestId)->where('publish', 1)->latestRevision(true)->pluck('reportable_id')->all();
        $this->assertSame([$published->id], $ids);
    }

    public function test_editing_an_approved_report_keeps_the_creator_name(): void
    {
        $approved = $this->createReport(CalibrationWeightIndicator::class, $this->jobRequestId, '050', $this->creator->id, $this->editor->id);

        $this->put(route('calibrationWeightIndicator.update', $approved->id), [
            'job_request_id' => $this->jobRequestId,
            'code' => '050',
            'inspection_data' => [],
        ])->assertRedirect();

        $revision = CalibrationWeightIndicator::where('job_request_id', $this->jobRequestId)->latest('id')->first();
        $this->assertNotSame($approved->id, $revision->id);
        $this->assertSame($this->creator->id, (int) $revision->report->user_id);
        $this->assertSame($this->editor->id, (int) $revision->report->user_id_edit);

        $this->get(route('calibrationWeightIndicator.show', $revision->id))->assertOk()
            ->assertViewHas('person_make_report', 'Report Creator')
            ->assertSee('BY: Report Editor');
    }

    public function test_forklift_brakes_are_saved_and_printed_as_chosen(): void
    {
        $forklift = $this->createReport(Forklift::class, $this->jobRequestId, '001', $this->creator->id);
        $page = Forklift2::create(['forklift_id' => $forklift->id, 'lfr2_3' => '0', 'lfr2_5' => '0', 'lfr2_7' => '1', 'lfr2_4' => 'note']);
        $page->refresh();

        $this->assertSame('note', $page->lfr2_4);
        $print = function ($value) use ($page) {
            ob_start();
            $page->satisfactory($value);
            return ob_get_clean();
        };
        $this->assertSame('Satisfactory', $print($page->lfr2_5));
        $this->assertSame('Not Satisfactory', $print($page->lfr2_7));
        $this->assertSame('', $print($page->lfr2_9));
    }

    public function test_editing_page_one_of_an_approved_report_copies_page_two(): void
    {
        $forklift = $this->createReport(Forklift::class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        Forklift2::create(['forklift_id' => $forklift->id, 'lfr2_3' => '0']);
        $overhead = $this->createReport(OverheadCrane::class, $this->jobRequestId, '002', $this->creator->id, $this->editor->id);
        OverheadCrane2::forceCreate(['overhead_crane_id' => $overhead->id]);

        $fields = ['lcr_1' => $this->jobRequestId, 'lcr_6' => '01-01-2026', 'lcr_7' => '01-07-2026', 'imagedata' => 'x'];
        for ($i = 1; $i <= 46; $i++) {
            $fields += ["lfr_$i" => 'x', "locr_$i" => 'x', "lcr_$i" => 'x'];
        }
        $fields['lfr_1'] = $this->jobRequestId;
        $this->putJson(route('forklift.update', $forklift->id), $fields + ['code' => '001'])->assertOk();
        $this->putJson(route('overheadCrane.update', $overhead->id), $fields + ['code' => '002'])->assertOk();

        $newForklift = Forklift::where('job_request_id', $this->jobRequestId)->latest('id')->first();
        $newOverhead = OverheadCrane::where('job_request_id', $this->jobRequestId)->latest('id')->first();
        $this->assertNotSame($forklift->id, $newForklift->id);
        $this->assertNotSame($overhead->id, $newOverhead->id);
        foreach ([$forklift->fresh(), $newForklift] as $row) {
            $this->assertNotNull($row->forklift2);
        }
        foreach ([$overhead->fresh(), $newOverhead] as $row) {
            $this->assertNotNull($row->overheadcrane2);
        }
    }

    public function test_the_registers_download_as_excel_with_one_row_per_report(): void
    {
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id, ['lcr_10' => 'Old description']);
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, null, ['lcr_10' => 'New description']);
        $this->createReport(Mpipt::class, $this->jobRequestId, '002', $this->creator->id);
        $lregister = $this->createReport(Lregister::class, $this->jobRequestId, '003', $this->creator->id);
        $nregister = $this->createReport(Nregister::class, $this->jobRequestId, '004', $this->creator->id);

        $text = $this->sheetText(route('lregister.exportExcel', $lregister->id));
        $this->assertStringContainsString('New description', $text);
        $this->assertStringNotContainsString('Old description', $text);

        $this->assertStringContainsString('/002', $this->sheetText(route('nregister.exportExcel', $nregister->id)));
    }

    private function sheetText(string $url): string
    {
        $response = $this->get($url)->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $response->headers->get('content-disposition'));
        $sheet = IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();

        return json_encode($sheet->toArray(), JSON_UNESCAPED_SLASHES);
    }

    /** @dataProvider listProvider */
    public function test_all_is_the_sum_of_the_statuses(string $route, string $class): void
    {
        $published = [];
        foreach ([['001', true], ['002', false], ['003', true], ['003', false], ['004', false], ['005 - Duplicated', false], ['006 - Duplicated', false]] as [$code, $approved]) {
            $published[$code] = $this->createReport($class, $this->jobRequestId, $code, $this->creator->id, $approved ? $this->editor->id : null);
        }
        // published without an approval, and a clone marked published: they were in no filter
        InspectionReport::where('reportable_type', $class)
            ->whereIn('reportable_id', [$published['004']->id, $published['006 - Duplicated']->id])->toBase()->update(['publish' => 1]);

        $all = array_keys($this->listed($route, $class, ''));
        $parts = array_merge(...array_map(fn ($preset) => array_keys($this->listed($route, $class, $preset)), ['approved', 'need_approve', 'need_publish']));
        sort($all);
        sort($parts);
        $this->assertCount(6, $all);
        $this->assertSame($all, $parts);
    }

    /** Reports a list says it has, for each filter. */
    private function listTotals(string $route): array
    {
        $totals = [];
        foreach (['total' => '', 'approved' => 'approved', 'need_approve' => 'need_approve', 'need_publish' => 'need_publish'] as $key => $preset) {
            $response = $this->getJson(route($route, ['smart_preset' => $preset, 'length' => -1, 'draw' => 1, 'start' => 0]))->assertOk();
            $this->assertNull($response->json('error'), (string) $response->json('error'));
            $this->assertCount($response->json('recordsTotal'), $response->json('data'));
            $totals[$key] = $response->json('recordsTotal');
        }

        return $totals;
    }

    /** Numbers of the section pages for a report type. */
    private function sectionTotals(string $class): array
    {
        $metrics = new \ReflectionMethod(\App\Http\Controllers\Dashboard\Inspection\InspectionCatalogController::class, 'resolveReportMetricsByType');
        $metrics->setAccessible(true);
        $row = $metrics->invoke(
            app(\App\Http\Controllers\Dashboard\Inspection\InspectionCatalogController::class),
            collect([['items' => [['policy' => $class]]]])
        )[$class] ?? [];

        return collect(['total', 'approved', 'need_approve', 'need_publish'])
            ->mapWithKeys(fn ($key) => [$key => $row[$key . '_count'] ?? 0])->all();
    }

    public static function everyListProvider(): array
    {
        return self::listProvider() + [
            'Lregister' => ['getDataForDataTable.lregister', Lregister::class],
            'Nregister' => ['getDataForDataTable.nregister', Nregister::class],
            'DrawingInspection' => ['getDataForDataTable.drawingInspection', DrawingInspection::class],
        ];
    }

    /** @dataProvider everyListProvider */
    public function test_the_section_numbers_are_the_numbers_of_the_list(string $route, string $class): void
    {
        $this->assertSame($before = $this->sectionTotals($class), $this->listTotals($route));

        $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $this->createReport($class, $this->jobRequestId, '002', $this->creator->id);
        $this->createReport($class, $this->jobRequestId, '003 - Duplicated', $this->creator->id);

        // the JCF of a supplier
        $supplierJcf = $this->createJobRequest($this->creator->id);
        $supplierId = DB::table('suppliers')->insertGetId(['name' => 'Test Supplier']);
        DB::table('job_requests')->where('id', $supplierJcf)->update(['client_id' => null, 'supplier_id' => $supplierId]);
        $this->createReport($class, $supplierJcf, '001', $this->creator->id, $this->editor->id);

        // left behind by a deleted report, a deleted JCF, and an edit that was not finished
        $deleted = $this->createReport($class, $this->jobRequestId, '004', $this->creator->id, $this->editor->id);
        DB::table($deleted->getTable())->where('id', $deleted->id)->delete();
        $deletedJcf = $this->createJobRequest($this->creator->id);
        $this->createReport($class, $deletedJcf, '001', $this->creator->id);
        DB::table('jcf_statuses')->where('job_request_id', $deletedJcf)->delete();
        DB::table('job_requests')->where('id', $deletedJcf)->delete();
        $unfinished = $this->createReport($class, $this->jobRequestId, '002', $this->creator->id);
        InspectionReport::where('reportable_type', $class)->where('reportable_id', $unfinished->id)->delete();

        $expected = ['total' => $before['total'] + 4, 'approved' => $before['approved'] + 2,
            'need_approve' => $before['need_approve'] + 1, 'need_publish' => $before['need_publish'] + 1];
        $this->assertSame($expected, $this->sectionTotals($class));
        $this->assertSame($expected, $this->listTotals($route));
    }

    public function test_a_supplier_report_is_found_by_the_supplier_name(): void
    {
        $supplierId = DB::table('suppliers')->insertGetId(['name' => 'Only Supplier <X>']);
        DB::table('job_requests')->where('id', $this->jobRequestId)->update(['client_id' => null, 'supplier_id' => $supplierId]);

        $lists = array_intersect_key(self::everyListProvider(), array_flip(['Crane', 'OverheadCrane', 'Forklift', 'Defect', 'Lregister', 'TreatingIron',
            'WitnessHydro', 'Attached', 'High2Pressure', 'High3Pressure', 'HighPressure', 'Summary', 'Ultrasonic']));
        $this->assertCount(13, $lists);
        foreach ($lists as $name => [$route, $class]) {
            $this->createReport($class, $this->jobRequestId, '001', $this->creator->id);
            $response = $this->getJson(route($route, ['length' => 10, 'draw' => 1, 'start' => 0, 'columns' => [
                ['data' => 'client', 'name' => 'client', 'searchable' => 'true', 'orderable' => 'false', 'search' => ['value' => 'Only Supplier', 'regex' => 'false']],
            ]]))->assertOk();
            $this->assertSame(1, $response->json('recordsFiltered'), $name . ' ' . $response->json('error'));
            $this->assertStringContainsString('Only Supplier &lt;X&gt;', $response->json('data.0.client'), $name);
            $this->assertStringContainsString(route('supplier.show', $supplierId), $response->json('data.0.client'), $name);
        }
    }

    /** Their pages have no Approve button, so a published one was in Need Approve for ever. */
    public function test_a_published_register_is_approved(): void
    {
        foreach (InspectionReport::TYPES_WITHOUT_APPROVAL as $class) {
            $route = 'getDataForDataTable.' . lcfirst(class_basename($class));
            $before = $this->listTotals($route);
            $register = $this->createReport($class, $this->jobRequestId, '001', $this->creator->id);
            $this->assertSame($before['need_approve'] + 1, $this->listTotals($route)['need_approve']);

            InspectionReport::where('reportable_type', $class)->where('reportable_id', $register->id)->toBase()->update(['publish' => 1]);

            $after = $this->listTotals($route);
            $this->assertSame([$before['approved'] + 1, $before['need_approve']], [$after['approved'], $after['need_approve']]);
            $this->assertSame($after, $this->sectionTotals($class));
            $this->assertTrue($register->fresh()->report->isApproved());
        }

        // every other report still needs a user's approval
        $crane = $this->createReport(Crane::class, $this->jobRequestId, '002', $this->creator->id);
        InspectionReport::where('reportable_type', Crane::class)->where('reportable_id', $crane->id)->toBase()->update(['publish' => 1]);
        $this->assertSame([$crane->id], array_keys($this->listed('getDataForDataTable.crane', Crane::class, 'need_approve')));
        $this->assertFalse($crane->fresh()->report->isApproved());
    }

    public function test_the_section_page_counts_add_up(): void
    {
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
        $this->createReport(Crane::class, $this->jobRequestId, '002', $this->creator->id);
        $this->createReport(Forklift::class, $this->jobRequestId, '003 - Duplicated', $this->creator->id);

        $page = $this->get(route('inspection.catalog.lifting'))->assertOk()->getContent();
        $counts = [];
        foreach (['all', 'approved', 'need_approve', 'need_publish'] as $tag) {
            $this->assertSame(1, preg_match('/data-filter-tag="' . $tag . '">[^<]*<strong>(\d+)</', $page, $match), $tag);
            $counts[$tag] = (int) $match[1];
        }
        $this->assertGreaterThanOrEqual(3, $counts['all']);
        $this->assertSame($counts['all'], $counts['approved'] + $counts['need_approve'] + $counts['need_publish']);
    }

    public function test_deleting_a_report_deletes_all_its_revisions_and_nothing_else(): void
    {
        $otherJcf = $this->createJobRequest($this->creator->id);
        foreach ([Crane::class => 'crane', CalibrationWeightIndicator::class => 'calibrationWeightIndicator', Mpipt::class => 'mpipt', Lregister::class => 'lregister', Nregister::class => 'nregister'] as $class => $route) {
            $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
            $this->createReport($class, $this->jobRequestId, '001', $this->creator->id, $this->editor->id);
            $latest = $this->createReport($class, $this->jobRequestId, '001', $this->creator->id);
            $kept = [
                $this->createReport($class, $this->jobRequestId, '002', $this->creator->id)->id,
                $this->createReport($class, $this->jobRequestId, '001 - Duplicated', $this->creator->id)->id,
                $this->createReport($class, $otherJcf, '001', $this->creator->id)->id,
            ];

            $this->deleteJson(route("$route.destroy", $latest->id))->assertOk()->assertJsonStructure(['success']);

            $jobs = [$this->jobRequestId, $otherJcf];
            $this->assertSame($kept, $class::whereIn('job_request_id', $jobs)->orderBy('id')->pluck('id')->all(), $route);
            $this->assertEqualsCanonicalizing($kept, InspectionReport::where('reportable_type', $class)->whereIn('job_request_id', $jobs)->pluck('reportable_id')->map(fn ($id) => (int) $id)->all(), $route);
        }
    }

    public function test_deleting_a_report_deletes_its_pdf(): void
    {
        $crane = $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id);
        $pdf = 'pdf/inspection/lifting/crane/' . $crane->job_request->code . '/001.pdf';
        Storage::disk('public')->put($pdf, 'x');

        $this->deleteJson(route('crane.destroy', $crane->id))->assertOk();

        Storage::disk('public')->assertMissing($pdf);
    }

    public function test_the_registers_export_text_that_looks_like_a_formula_and_lists(): void
    {
        $this->createReport(Crane::class, $this->jobRequestId, '001', $this->creator->id, null, ['lcr_10' => '=> 5T (crane', 'lcr_15' => "5\x02T"]);
        $this->createReport(\App\Models\Inspection\Lifting\ThroughExamination::class, $this->jobRequestId, '002', $this->creator->id, null, ['lter_10' => '{"pop1":["A1","A2"],"pop20":"Sling"}']);
        $this->createReport(Mpipt::class, $this->jobRequestId, '003', $this->creator->id, null, ['nmpr_28' => '=ID-1']);
        $lregister = $this->createReport(Lregister::class, $this->jobRequestId, '004', $this->creator->id);
        $nregister = $this->createReport(Nregister::class, $this->jobRequestId, '005', $this->creator->id);

        foreach ([['lregister', $lregister, ['=> 5T (crane', 'A1, A2']], ['nregister', $nregister, ['=ID-1']]] as [$route, $register, $expected]) {
            $response = $this->get(route("$route.exportExcel", $register->id))->assertOk();
            $cells = collect(IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet()->toArray(null, false, false))->flatten();
            foreach ($expected as $text) {
                $this->assertTrue($cells->contains($text), $text);
            }
        }
    }
}
