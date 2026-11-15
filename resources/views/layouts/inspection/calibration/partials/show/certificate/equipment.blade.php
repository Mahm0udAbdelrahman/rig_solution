{{--
    Label / value grid of the calibration certificates (equipment under calibration / test).
    @include('layouts.inspection.calibration.partials.show.certificate.equipment', [
        'title' => 'Equipment Under Calibration',
        'rows' => [['Equipment Description', $value], ['Serial Number:', $serial, 'Code Number', $code]],
        'spans' => [2, 3, 2, 4],   // optional: label / value / label / value columns of a pair row (11 in all);
                                   // the default matches the client block, so the second label lines up under "JCF Number:"
    ])
    A row with 2 entries spans the page (label + value), a row with 4 entries is a pair.
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$spans = $spans ?? [2, 3, 2, 4];
@endphp
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $cert::rowHeight(30.75) }}"><td colspan="11" class="sec">{{ $title }}</td></tr>
	@foreach($rows as $row)
		<tr style="height: {{ $cert::rowHeight(39) }}">
			@if(count($row) === 2)
				<td colspan="{{ $spans[0] }}" class="labt">{{ $row[0] }}</td>
				<td colspan="{{ 11 - $spans[0] }}" class="val">{{ $row[1] }}</td>
			@else
				<td colspan="{{ $spans[0] }}" class="labt">{{ $row[0] }}</td>
				<td colspan="{{ $spans[1] }}" class="val">{{ $row[1] }}</td>
				<td colspan="{{ $spans[2] }}" class="labt">{{ $row[2] }}</td>
				<td colspan="{{ $spans[3] }}" class="val">{{ $row[3] }}</td>
			@endif
		</tr>
	@endforeach
</table>
