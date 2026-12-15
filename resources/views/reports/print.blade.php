<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $types[$type] }} — DWCC Space Pass</title>
<style>@page{size:A3 landscape;margin:14mm}body{font:14px Arial,sans-serif;color:#254633}h1{font-size:24px}table{width:100%;border-collapse:collapse;table-layout:fixed}td,th{border:1px solid #bccdb6;padding:10px;text-align:left;overflow-wrap:anywhere;vertical-align:top}th{background:#edf3e7}thead{display:table-header-group}tr{break-inside:avoid}.request-id,.request-datetime,.request-status{white-space:nowrap;overflow-wrap:normal}.sp-badge{display:inline-block;border-radius:999px;padding:4px 9px;font-size:11px;font-weight:700}.sp-badge-success{background:#e2f2e7;color:#245a3c}.sp-badge-warning{background:#fff0c7;color:#805c08}.sp-badge-orange{background:#ffead8;color:#914414}.sp-badge-danger{background:#f8dddd;color:#8b2828}.sp-badge-neutral{background:#eceeed;color:#56605a}button{padding:12px;background:#285e45;color:#fff;border:0;border-radius:8px;cursor:pointer}@media print{button,.instructions{display:none}}</style></head>
<body><button type="button" onclick="window.print()">Print / Save as PDF</button><p class="instructions">Use your browser’s Print dialog to save as PDF.</p>
<h1>{{ $types[$type] }}</h1><p>{{ $counts['matching'] }} matching requests · Generated {{ now()->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</p>
<table><thead><tr>@foreach(\App\Services\ReservationReportService::COLUMNS as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead><tbody>
@forelse($rows as $row)<tr>@foreach($row as $column => $cell)<td class="{{ $column === 0 ? 'request-id' : (in_array($column, [6, 7], true) ? 'request-datetime' : ($column === 8 ? 'request-status' : '')) }}">@if($column === 8)<x-status-badge>{{ $cell }}</x-status-badge>@else{{ $cell }}@endif</td>@endforeach</tr>@empty<tr><td colspan="10">No matching requests.</td></tr>@endforelse
</tbody></table>
@if($accountability->isNotEmpty())
<h2>Equipment accountability</h2><table><thead><tr>@foreach(\App\Services\ReservationReportService::ACCOUNTABILITY_COLUMNS as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead><tbody>
@foreach($accountability as $item)<tr><td>{{ $item['equipment'] }}</td><td>{{ $item['status'] }}</td><td>{{ $item['requested'] }}</td><td>{{ $item['returned'] }}</td><td>{{ $item['damaged'] }}</td><td>{{ $item['lost'] }}</td><td>{{ $item['outstanding'] }}</td><td>{{ $item['overdue'] ? 'Yes' : 'No' }}</td><td>{{ $item['expected'] }}</td></tr>@endforeach
</tbody></table>@endif
</body></html>
