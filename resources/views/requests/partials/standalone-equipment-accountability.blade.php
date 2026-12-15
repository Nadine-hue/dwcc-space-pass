<section class="sp-card sp-request-card" aria-labelledby="equipment-accountability-heading">
    <div class="sp-card-heading">
        <div>
            <h2 id="equipment-accountability-heading">Equipment accountability</h2>
            <p>Return and inspection status of approved equipment.</p>
        </div>
    </div>
    @if($request->attendance_status === 'No Show')
        <p>No-show recorded; the reservation was released.</p>
    @elseif($equipmentTotals['approved'] > 0)
        <dl class="sp-accountability-summary">
            <div><dt>Approved</dt><dd>{{ $equipmentTotals['approved'] }}</dd></div>
            <div><dt>Accounted</dt><dd>{{ $equipmentTotals['accounted'] }}</dd></div>
            <div><dt>Outstanding</dt><dd>{{ $equipmentTotals['outstanding'] }}</dd></div>
            <div><dt>Incidents</dt><dd>{{ $equipmentTotals['incidents'] }}</dd></div>
        </dl>
    @endif
    @if($equipmentRows->isEmpty())
        <p>No equipment accountability records in your office scope.</p>
    @else
        <div class="sp-table-wrap" tabindex="0" role="region" aria-label="Equipment accountability quantities">
            <table class="sp-table sp-accountability-table">
                <thead>
                    <tr>
                        <th scope="col">Equipment</th>
                        <th scope="col">Status</th>
                        <th scope="col">Qty.</th>
                        <th scope="col">Good</th>
                        <th scope="col">Damaged</th>
                        <th scope="col">Lost</th>
                        <th scope="col">Never Collected</th>
                        <th scope="col">Outstanding</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipmentRows as $row)
                        @php
                            $item = $row['item'];
                            $balance = $row['status'];
                        @endphp
                        <tr>
                            <th scope="row">
                                <strong>{{ $item->resource?->name }}</strong>
                                <small>{{ $item->resource?->code }} · {{ $item->resource?->office?->name ?? 'Managing office unavailable' }}</small>
                                @if($balance['requested'] !== $balance['approved'])
                                    <small>Originally requested: {{ $balance['requested'] }}</small>
                                @endif
                                @if($item->fulfillment_status === 'Excluded')
                                    <small>Excluded · {{ $item->exclusionDecision?->reason ?? 'Reason unavailable' }}</small>
                                @endif
                            </th>
                            <td>
                                @if($balance['label'])
                                    @include('equipment-accountability.status', ['accountability' => $balance])
                                    @if($balance['returned'] > $balance['good'] + $balance['damaged'])
                                        <small>Condition not recorded for {{ $balance['returned'] - $balance['good'] - $balance['damaged'] }} returned.</small>
                                    @endif
                                @else
                                    <span class="sp-accountability-muted">—</span>
                                @endif
                            </td>
                            @foreach(['approved', 'good', 'damaged', 'lost', 'notCollected', 'outstanding'] as $key)
                                <td @class(['sp-accountability-muted' => $balance[$key] === 0,
                                    'sp-accountability-attention' => $balance[$key] > 0 && in_array($key, ['outstanding', 'damaged', 'lost'], true)])>
                                    {{ $balance['label'] ? $balance[$key] : '—' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                @if($equipmentTotals['approved'] > 0 && $request->attendance_status !== 'No Show')
                    <tfoot><tr>
                        <th scope="row" colspan="2">Total</th>
                        @foreach(['approved', 'good', 'damaged', 'lost', 'notCollected', 'outstanding'] as $key)
                            <td @class(['sp-accountability-muted' => $equipmentTotals[$key] === 0])>{{ $equipmentTotals[$key] }}</td>
                        @endforeach
                    </tr></tfoot>
                @endif
            </table>
        </div>
        @if($equipmentTotals['incidents'] > 0)
            <div class="sp-alert sp-alert-warning sp-accountability-incidents">
                <strong>Unresolved {{ \Illuminate\Support\Str::plural('incident', $equipmentTotals['incidents']) }}</strong>
                @foreach($equipmentRows as $row)
                    @include('equipment-accountability.unresolved-incidents', ['item' => $row['item'], 'incidents' => $row['status']['unresolvedIncidents']])
                @endforeach
            </div>
        @endif
        @if($equipmentRows->contains(fn ($row) => $row['item']->movements->isNotEmpty() || $row['item']->incidents->isNotEmpty()))
            <details class="sp-accountability-history">
                <summary>Accountability history</summary>
                @foreach($equipmentRows as $row)
                    @if($row['item']->movements->isNotEmpty() || $row['item']->incidents->isNotEmpty())
                        <h3>{{ $row['item']->resource?->name }}</h3>
                        @include('requests.partials.equipment-accountability-history', ['item' => $row['item']])
                    @endif
                @endforeach
            </details>
        @endif
    @endif
</section>
