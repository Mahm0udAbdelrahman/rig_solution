{{-- "The instrument is in / out of specification" and the statement lines of the calibration certificates (Excel rows 53-58) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$inSpec = ($model->specification_status ?: 'in') !== 'out';
	// older Pressure Test reports start their statement with a "Statement" title and end it with a "."
	$statementLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $model->statement)), fn ($line) => !in_array(strtolower($line), ['', '.', 'statement'], true)));
@endphp
{{-- Rows 53-58: specification + statement --}}
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(24) }}">
		<td colspan="11" class="tnr b l f20 pgx-dark g25">{{ $inSpec ? 'The instrument is in specification:' : 'The instrument is out of specification:' }}</td>
	</tr>
	@foreach($statementLines as $line)
		<tr class="nb" style="height: {{ $pt(27.6) }}"><td colspan="11" class="verdana f14" style="font-size: 10.5px;">{{ $line }}</td></tr>
	@endforeach
</table>
