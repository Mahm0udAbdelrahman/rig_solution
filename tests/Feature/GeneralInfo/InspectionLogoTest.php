<?php

namespace Tests\Feature\GeneralInfo;

use App\Models\GeneralInfo\InspectionLogo;
use App\Models\Inspection\Calibration\CalibrationWeightIndicator;
use App\Models\Inspection\Lifting\Crane;
use App\Models\Inspection\Lifting\Lregister;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Fixtures\CreatesRigData;
use Tests\TestCase;

class InspectionLogoTest extends TestCase
{
    use CreatesRigData;
    use DatabaseTransactions;

    private $user;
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
        InspectionLogo::query()->delete();
        $this->user = $this->createUser('Logo Editor');
        $this->jobRequestId = $this->createJobRequest($this->user->id);
        $this->actingAs($this->user);
    }

    private function save(array $logos, array $reports = [Crane::class, CalibrationWeightIndicator::class], ?InspectionLogo $on = null): InspectionLogo
    {
        $data = ['name' => 'L', 'logos' => $logos, 'related_inspections' => $reports];
        $response = $on ? $this->put(route('inspectionLogo.update', $on->id), $data) : $this->post(route('inspectionLogo.store'), $data);
        $response->assertRedirect(route('inspectionLogo.index'))->assertSessionHasNoErrors();

        return $on ? $on->fresh() : InspectionLogo::latest('id')->first();
    }

    private function png(): UploadedFile
    {
        return UploadedFile::fake()->image('logo.png', 60, 40);
    }

    public function test_any_number_of_logos_prints_on_any_report(): void
    {
        $crane = $this->createReport(Crane::class, $this->jobRequestId, '001', $this->user->id, null, ['lcr_38' => '[]']);
        $certificate = $this->createReport(CalibrationWeightIndicator::class, $this->jobRequestId, '050', $this->user->id);
        $setting = null;

        foreach ([3, 1, 0, 5, 2] as $count) {
            $setting = $this->save(array_fill(0, $count, ['file' => $this->png(), 'drop' => 7]), on: $setting);
            $this->assertCount($count, $setting->logos);
            foreach ([route('crane.show', $crane->id), route('calibrationWeightIndicator.show', $certificate->id)] as $url) {
                $page = $this->get($url)->assertOk()->getContent();
                $this->assertSame($count, substr_count($page, 'storage/images/inspection-logos/'), "$count on $url");
            }
            $this->get(route('inspectionLogo.index'))->assertOk();
            $this->get(route('inspectionLogo.edit', $setting->id))->assertOk();
        }
        $this->get(route('inspectionLogo.create'))->assertOk();
    }

    public function test_logos_can_be_reordered_replaced_moved_and_removed(): void
    {
        $setting = $this->save([['file' => $this->png()], ['built_in' => 'rig', 'drop' => 25], ['file' => $this->png()]]);
        [$a, $b, $c] = $setting->logos;
        $this->assertSame([0, 25, 0], array_column($setting->logos, 'drop'));

        $setting = $this->save(['x' => ['id' => $c['id'], 'drop' => 40], 'y' => ['id' => $a['id'], 'file' => $this->png()]], on: $setting);

        $this->assertSame([$c['id'], $a['id']], array_column($setting->logos, 'id'));
        $this->assertSame($c['path'], $setting->logos[0]['path']);
        $this->assertSame(40, $setting->logos[0]['drop']);
        $this->assertNotSame($a['path'], $setting->logos[1]['path']);
    }

    public function test_an_empty_row_or_another_file_type_is_refused(): void
    {
        foreach ([[], ['id' => 'x', 'path' => '../.env'], ['file' => UploadedFile::fake()->create('a.pdf', 5)]] as $row) {
            $this->post(route('inspectionLogo.store'), ['name' => 'L', 'logos' => [$row + ['drop' => 0]]])->assertSessionHasErrors();
        }
        $this->assertSame(0, InspectionLogo::count());
    }

    public function test_a_header_logo_saved_before_keeps_its_logos_with_the_second_one_lower(): void
    {
        foreach (['images/one.png', 'images/two.png'] as $path) {
            Storage::disk('public')->put($path, 'x');
        }
        InspectionLogo::create(['name' => 'Old', 'logo' => 'images/one.png', 'second_logo' => 'images/two.png', 'certificate_logos' => 'both_reversed', 'related_inspections' => [Crane::class, CalibrationWeightIndicator::class]]);

        $print = fn ($model) => array_map(fn ($logo) => [$logo['path'], $logo['drop']], $model->headerLogos());
        $this->assertSame([['images/two.png', 0], ['images/one.png', 25]], $print(new CalibrationWeightIndicator()));
        $this->assertSame([['images/one.png', 0]], $print(new Crane()));
        $this->assertSame([['app-assets/images/logo/combined-logo.png', 0]], $print(new Lregister()));
    }

    public function test_one_certificate_can_choose_its_own_logos(): void
    {
        $setting = $this->save([['file' => $this->png()], ['file' => $this->png()], ['file' => $this->png()]]);
        [$a, $b, $c] = array_column($setting->logos, 'id');
        $print = function (?string $choice) {
            return array_column((new CalibrationWeightIndicator(['certificate_logos' => $choice]))->headerLogos(), 'id');
        };

        $this->assertSame([$a, $b, $c], $print(null));
        $this->assertSame([$c, $a], $print("$c,$a"));
        $this->assertSame([], $print('none'));
        $this->assertSame(['second'], $print('second')); // saved before the free list
        $this->assertSame([$a, $b, $c], $print('gone'));

        $certificate = $this->createReport(CalibrationWeightIndicator::class, $this->jobRequestId, '050', $this->user->id, null, ['certificate_logos' => "$c,$a"]);
        $this->get(route('calibrationWeightIndicator.edit', $certificate->id))->assertOk()->assertSee('value="' . "$c,$a" . '"', false);
        $this->get(route('calibrationWeightIndicator.create'))->assertOk()->assertSee('Header logos on this certificate');
    }

    public function test_the_excel_register_holds_every_logo(): void
    {
        $this->save([['file' => $this->png()], ['built_in' => 'rig'], ['built_in' => 'egac']], [Lregister::class]);
        $register = $this->createReport(Lregister::class, $this->jobRequestId, '003', $this->user->id);

        $response = $this->get(route('lregister.exportExcel', $register->id))->assertOk();
        $sheet = IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();
        $this->assertCount(3, $sheet->getDrawingCollection());
    }
}
