@extends('layouts.app')

@extends('layouts.styles.paper')

@php
	$content = \App\Support\QuotationContent::class;
	$jcf = $qutation->jobRequest;
	$owner = optional($jcf)->client ?: optional($jcf)->supplier;
	$person = optional($jcf)->contactPeopleShow;
	$images = asset('app-assets/images/quotation') . '/';
	$longDate = function ($value) {
		$date = preg_match('/^\d{1,2}-\d{1,2}-\d{4}$/', (string) $value) ? \DateTime::createFromFormat('!d-m-Y', $value) : false;
		return $date ? $date->format('F j, Y') : (string) $value;
	};
	$unit = fn ($value) => in_array($value, [null, '', 'null'], true) ? '' : ucwords($value);
	$tables = $content::sections($qutation->items);
	$termGroups = $content::sections($qutation->terms, 'General Terms & Conditions');
	$payments = $content::decode($qutation->payment_method);
	$sign = fn ($user) => optional(optional($user)->employee)->esign;
	$name = fn ($user) => optional(optional($user)->employee)->name;
	// place of the pictures on the cover: left %, top px
	$circles = ['pipes' => [0, 400], 'ut-device' => [0, 595], 'magnetic' => [0, 790], 'lifting-gear' => [0, 985], 'load-test' => [2.9, 1165],
		'drops' => [19.2, 1222], 'pressure-tester' => [34.6, 1262], 'gauge' => [51, 1286], 'torque-bench' => [67.2, 1286], 'quality' => [82.4, 1270]];
@endphp

@section('document_pages')
	@include('layouts.work-flow.qutation.partials.styles')

	<div class="card donw qp-page qp-cover">
		<div class="qp-body">
			<img class="qp-cover-logo" src="{{ asset('app-assets/images/logo/logo.png') }}" alt="Rig Solution">
			<div class="qp-cover-name"><b>Rig Solution Engineering</b><span>Electromechanical Engineering &amp; Oil Services</span></div>
			<img class="qp-swoosh" src="{{ $images }}swoosh.png" alt="">
			@foreach($circles as $image => [$left, $top])
				<img class="qp-circle" src="{{ $images . $image }}.png" alt="" style="left: {{ $left }}%; top: {{ $top }}px;">
			@endforeach
			<div class="qp-box" style="top: 420px;"><span>To:</span><span>{{ optional($owner)->name }}</span></div>
			<div class="qp-box" style="top: 535px;">
				<span>Att.:</span>
				<span>{{ optional($person)->name }}
					@if(optional($person)->email || optional($person)->tel)
						<span class="contact">
							@if($person->email)<span>email: {{ $person->email }}</span>@endif
							@if($person->tel)<span>Contact: {{ $person->tel }}</span>@endif
						</span>
					@endif
				</span>
			</div>
			<div class="qp-box" style="top: 670px;"><span>Subject:</span><span>{{ $qutation->subject }}</span></div>
			<div class="qp-box" style="top: 805px;"><span>Quotation /Price:</span><span>{{ $qutation->code }}</span>@if($revision_mark !== '')<span class="rev">{{ $revision_mark }}</span>@endif</div>
			<div class="qp-box" style="top: 920px;"><span>Date:</span><span>{{ $longDate($qutation->creation_date) }}</span></div>
			@if($qutation->validity)
				<div class="qp-box" style="top: 1035px;"><span>Validity:</span><span>{{ $longDate($qutation->validity) }}</span></div>
			@endif
		</div>
		<div class="qp-foot">
			@include('layouts.styles.footer-values', ['footerValues' => $footer_values, 'page_number' => '1 of 1'])
			<div class="address">{!! ($footerAddress ?? \App\Models\GeneralInfo\FooterAddress::getFooterAddress())->getPartsHtml() !!}</div>
		</div>
	</div>

	{{-- The rest of the document. The script below puts it on A4 pages: a "keep" block stays with the one after it, and a
	     table that goes on to another page repeats its "repeat" blocks there. --}}
	<div id="qp-source">
		<div class="qp-head">
			<img src="{{ asset('app-assets/images/logo/logo.png') }}" alt="Rig Solution">
			<div class="text-right">
				<div>Quotation/Price Number: {{ $qutation->code }}{{ $revision_label }}</div>
				<div>Date: {{ $longDate($qutation->creation_date) }}</div>
			</div>
		</div>
		<div data-blocks>
			<div class="qp-row jcf th first" data-keep><div>JCF No</div><div>Client Reference</div><div>Delivery Promise</div><div>Delivery Location</div><div>Currency</div></div>
			<div class="qp-row jcf"><div>{{ optional($jcf)->code }}</div><div>{{ optional($owner)->code }}</div><div>{{ $qutation->deliveryText() }}</div><div>{{ $qutation->location }}</div><div>{{ $qutation->type }}</div></div>

			@foreach($tables as $number => $table)
				<div class="qp-bar" data-keep data-repeat="t{{ $number }}">{{ $table['title'] !== '' ? ($number + 1) . '.0 ' . $table['title'] : 'Services' }}</div>
				<div class="qp-row th" data-keep data-repeat="t{{ $number }}"><div class="w-code">Service Code</div><div class="txt">Service Description</div><div class="w-qty">QTY</div><div class="w-price">Price</div><div class="w-unit">Unit</div><div class="w-total">Total Price</div></div>
				@foreach($table['rows'] as $row)
					<div class="qp-row" data-part="t{{ $number }}">
						<div class="w-code">{{ $row['icode'] ?? '' }}</div>
						<div class="txt">{{ $row['idesc'] ?? '' }}</div>
						<div class="w-qty">{{ $row['pquantity'] ?? '' }}</div>
						<div class="w-price">{{ $row['price'] ?? '' }}</div>
						<div class="w-unit">{{ $unit($row['iper'] ?? null) }}</div>
						<div class="w-total">{{ $row['pamount'] ?? '' }}</div>
					</div>
				@endforeach
			@endforeach

			@foreach($termGroups as $group)
				{{-- "1.0 Memorandum" is a heading inside the terms, "Inspection Process Terms & Conditions" starts them --}}
				<div class="qp-bar {{ preg_match('/^\d/', $group['title']) ? 'sub' : '' }}" data-keep>{{ $group['title'] }}</div>
				@foreach($group['rows'] as $row)
					<div class="qp-row term">
						@if(!empty($row['conditionname']))<div class="w-no" @if(mb_strlen($row['conditionname']) > 5) style="width: 200px;" @endif>{{ $row['conditionname'] }}</div>@endif
						<div class="txt">{{ $row['conditiondesc'] ?? '' }}</div>
					</div>
				@endforeach
			@endforeach

			@if($payments)
				<div class="qp-bar" data-keep>Payment Terms &amp; Conditions</div>
				@foreach($payments as $row)
					<div class="qp-row term">
						@if(!empty($row['methodname']))<div class="w-no" @if(mb_strlen($row['methodname']) > 5) style="width: 200px;" @endif>{{ $row['methodname'] }}</div>@endif
						<div class="txt">{{ $row['methoddesc'] ?? '' }}</div>
					</div>
				@endforeach
			@endif

			<div class="qp-bar" data-keep>Authorization and Approval</div>
			<div class="qp-sign">
				<div>
					<b>Prepared By</b>
					<div>{{ $name($qutation->user) }}</div>
					@if($sign($qutation->user))<img src="{{ Storage::url('employees/') . $sign($qutation->user) }}" alt="">@endif
				</div>
				<div>
					<b>Reviewed &amp; Approved By</b>
					@if($qutation->user_id_approved)
						<div>{{ $name($qutation->user_approved) }}</div>
						<div class="stamped">
							@if($sign($qutation->user_approved))<img src="{{ Storage::url('employees/') . $sign($qutation->user_approved) }}" alt="">@endif
							<img src="{{ asset('app-assets/images/logo/stamp.jpeg') }}" class="stamp" alt="Stamp">
						</div>
					@elseif(empty($is_archived_revision) && Auth::user()->hasPermission('qutation', 'approve'))
						<button type="button" id="approve" data-html2canvas-ignore class="btn btn-info btn-print btn-lg"><i class="la la-paper-plane-o mr-50"></i>Approve This Quotation</button>
					@else
						<div>Waiting For Approve</div>
					@endif
				</div>
				<div><b>Client Approvals</b><div style="margin-top: 70px;">.........................................</div><div style="margin-top: 14px;">Signature &amp; Stamp</div></div>
			</div>
		</div>
	</div>

	<script>
	(function () {
		var source = document.getElementById('qp-source');
		var cover = document.querySelector('.qp-cover');
		var head = source.querySelector('.qp-head');
		var blocks = Array.prototype.slice.call(source.querySelector('[data-blocks]').children);
		var last = cover, body = null;

		function newPage() {
			var page = document.createElement('div');
			page.className = 'card donw qp-page';
			body = document.createElement('div');
			body.className = 'qp-body';
			body.appendChild(head.cloneNode(true));
			page.appendChild(body);
			page.appendChild(cover.querySelector('.qp-foot').cloneNode(true));
			last.parentNode.insertBefore(page, last.nextSibling);
			last = page;
		}
		function overflows() {
			var end = body.lastElementChild;
			return end.offsetTop + end.offsetHeight > body.offsetTop + body.clientHeight;
		}
		function flat() {
			// the first bar or row under the page head has nothing above it to share a line with
			var first = body.children[1];
			if (first) { first.classList.add(first.classList.contains('qp-bar') ? 'top' : 'first'); }
		}

		newPage();
		blocks.forEach(function (block) {
			body.appendChild(block);
			if (!overflows()) { return; }

			// move the block, with the headings that belong to it, to a new page
			var move = [block];
			while (move[0].previousElementSibling && move[0].previousElementSibling.hasAttribute('data-keep')) {
				move.unshift(move[0].previousElementSibling);
			}
			if (move[0].previousElementSibling === body.firstElementChild) {
				last.classList.add('qp-long');   // one block taller than a page: this page grows, nothing is cut
				return;
			}
			var repeated = [];
			if (move.length === 1 && block.dataset.part) {
				repeated = blocks.filter(function (other) { return other.dataset.repeat === block.dataset.part; })
					.map(function (other) { return other.cloneNode(true); });
			}
			newPage();
			repeated.concat(move).forEach(function (part) { body.appendChild(part); });
			flat();
			if (overflows()) { last.classList.add('qp-long'); }
		});
		source.remove();

		var pages = document.querySelectorAll('.qp-page');
		pages.forEach(function (page, i) {
			var cells = page.querySelectorAll('.qp-foot .row > div');
			cells[cells.length - 1].textContent = (i + 1) + ' of ' + pages.length;
		});
	})();
	</script>
@endsection

@include('layouts.scripts.approve', ['table' => 'qutations', 'id' => $qutation->id])
