<?php

namespace App\Http\Controllers\Dashboard\GeneralInfo;

use App\Http\Controllers\Controller;
use App\Models\GeneralInfo\Specification;
use App\Models\WorkFlow\QuotationTemplate;
use App\Support\QuotationContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** The services and terms a new quotation starts with. Quotations already made do not change. */
class QuotationStandardController extends Controller
{
    public function edit(string $kind = 'inspection')
    {
        $this->allow('viewAny');

        return view('layouts.organization.quotationStandard.edit', [
            'page_name' => 'Quotation Standards',
            'kind' => $kind,
            'kinds' => QuotationContent::KINDS,
            'content' => QuotationTemplate::content($kind),
        ]);
    }

    public function update(Request $request, string $kind)
    {
        $this->allow('create');

        QuotationTemplate::query()->updateOrCreate(['kind' => $kind], [
            'items' => json_encode(QuotationContent::items($request['items'])),
            'terms' => json_encode(QuotationContent::terms($request['terms'])),
            'payments' => json_encode(QuotationContent::payments($request['payments'])),
            'user_id' => Auth::id(),
        ]);

        return response()->json(['success' => 'Quotation standards saved. New quotations start with them.']);
    }

    /** Same permission as the other General Info pages of the menu (Footer Values, Header Logos, Footer Address). */
    private function allow(string $ability): void
    {
        abort_unless(Auth::user()->can('create', Specification::class) || Auth::user()->can($ability, Specification::class), 403);
    }
}
