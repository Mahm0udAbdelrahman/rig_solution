{{-- Form footer of a printed page, from its row in General Info > Footer Values --}}
<div class="row" style="font-size: 12px; color: black; font-weight: 600; margin-top: 3px;">
	<div class="col-1 bg-dark p-0 border-dark">
		<span style="margin-left: 3px;">Form No</span>
	</div>
	<div class="col-2 p-0 pl-1 border-dark">{{ optional($footerValues)->form_no }}</div>

	<div class="bg-dark col-1 p-0 border-dark">
		<span style="margin-left: 3px;">Issue No</span>
	</div>
	<div class="col-0.5 p-0 pl-1 border-dark" style="width: calc(0.5 * 8.33333333%);">
		<span style="margin:auto">
			{{ optional($footerValues)->issue_no }}
		</span>
	</div>

	<div class="bg-dark col-1 p-0 border-dark">
		<span style="margin-left: 3px;">Issue Date</span>
	</div>
	<div class="col-1 p-0 pl-1 border-dark">{{ optional($footerValues)->issue_date }}</div>

	<div class="bg-dark col-1 p-0 border-dark">
		<span style="margin-left: 3px;">Revision No</span>
	</div>
	<div class="col-0.5 p-0 pl-1 border-dark" style="width: calc(0.5 * 8.33333333%);">
		<span style="margin:auto">
			{{ optional($footerValues)->revision_no }}
		</span>
	</div>

	<div class="bg-dark col-1 p-0 border-dark">
		<span style="margin-left: 3px;">Revision Date</span>
	</div>
	<div class="col-1 p-0 pl-1 border-dark">{{ optional($footerValues)->revision_date }}</div>

	<div class="bg-dark col-1 p-0 border-dark">
		<span style="margin-left: 3px;">Page No.</span>
	</div>
	<div class="col-1 p-0 pl-1 border-dark">{{ $page_number ?? '' }}</div>
</div>
