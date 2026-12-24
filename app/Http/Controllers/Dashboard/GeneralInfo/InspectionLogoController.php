<?php

namespace App\Http\Controllers\Dashboard\GeneralInfo;

use App\Http\Controllers\Controller;
use App\Models\GeneralInfo\InspectionLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InspectionLogoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inspectionLogos = InspectionLogo::all();
		// dd($inspectionLogos[0]->related_inspections);
        return view('layouts.organization.inspectionLogo.index', [
            'page_name' => 'All Custom Header Logos',
            'dataList' => $inspectionLogos,
			'inspectionModels' => InspectionLogo::getAllInspectionModels()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
		$inspectionOptions = InspectionLogo::getAllInspectionModels();
		// dd($inspectionOptions);
        return view('layouts.organization.inspectionLogo.create', [
            'page_name' => 'Create Header Logo',
            'inspectionModels' => InspectionLogo::getAllInspectionModels()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['logo'] = '';
        $data['logos'] = $this->logos($request);
		$data['related_inspections'] = array_values((array) $request->input('related_inspections', []));
        $inspectionLogo = InspectionLogo::create($data);
        $inspectionLogo->takeOverRelatedInspections();
        return redirect()->route('inspectionLogo.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        dd("show", $id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(InspectionLogo $inspectionLogo)
    {
        return view('layouts.organization.inspectionLogo.edit', [
            'model' => $inspectionLogo,
            'page_name' => 'Edit Header Logo',
			'inspectionModels' => InspectionLogo::getAllInspectionModels($inspectionLogo)

        ]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InspectionLogo $inspectionLogo)
    {
        $data = $this->validated($request);
        $data['logos'] = $this->logos($request, $inspectionLogo);
		// unticking every report must clear the list (unchecked boxes are not submitted)
		$data['related_inspections'] = array_values((array) $request->input('related_inspections', []));
        $inspectionLogo->update($data);
        $inspectionLogo->takeOverRelatedInspections();
        return response()->redirectToRoute('inspectionLogo.index');
    }

    /**
     * Remove the specified resource from storage: its reports go back to the default header logo.
     *
     * @param  \App\Models\GeneralInfo\InspectionLogo  $inspectionLogo
     * @return \Illuminate\Http\Response
     */
    public function destroy(InspectionLogo $inspectionLogo)
    {
        $inspectionLogo->delete();
        return redirect()->route('inspectionLogo.index');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'logos' => 'nullable|array',
            'logos.*.file' => 'nullable|image',
            'logos.*.drop' => 'nullable|integer|min:0|max:' . InspectionLogo::MAX_DROP,
        ], [], ['logos.*.file' => 'logo file', 'logos.*.drop' => 'move down']);

        return $request->only('name');
    }

    /**
     * Logos of the form in their order. A row is a logo already on this header logo (id), one that comes with
     * the system (built_in) or an upload; an upload on an existing row replaces its picture.
     */
    private function logos(Request $request, ?InspectionLogo $inspectionLogo = null): array
    {
        $current = [];
        foreach ($inspectionLogo ? $inspectionLogo->editableLogos() : [] as $logo) {
            $current[$logo['id']] = $logo['path'];
        }

        $logos = [];
        foreach ((array) $request->input('logos', []) as $key => $row) {
            $id = (string) ($row['id'] ?? '');
            $isCurrent = isset($current[$id]) && !in_array($id, array_column($logos, 'id'), true);
            $file = $request->file("logos.$key.file");
            $path = $file
                ? $file->store('images/inspection-logos', 'public')
                : ($isCurrent ? $current[$id] : (InspectionLogo::BUILT_IN[$row['built_in'] ?? ''][1] ?? null));
            if (!$path) {
                throw ValidationException::withMessages(["logos.$key.file" => 'Choose a picture for every logo, or remove the empty row.']);
            }
            $logos[] = [
                'id' => $isCurrent ? $id : Str::lower(Str::random(6)),
                'path' => $path,
                'drop' => (int) ($row['drop'] ?? 0),
            ];
        }

        return $logos;
    }
}
