@if($item->movements->isNotEmpty())
    <ul>
        @foreach($item->movements->sortByDesc('occurred_at') as $movement)
            @php
                $movementRemarks = json_decode($movement->remarks ?: '{}', true) ?: [];
                $movementLabel = match ($movement->type) {
                    'release' => 'Released',
                    'return' => 'Returned',
                    'loss' => 'Lost',
                    'never_collected' => 'Never Collected',
                    'recovery' => 'Recovered',
                    default => str($movement->type)->headline(),
                };
            @endphp
            <li>
                {{ $movementLabel }} · {{ $movement->quantity }}
                @if($movement->item_condition !== $movementLabel)
                    · {{ $movement->item_condition }}
                @endif
                · {{ $movement->occurred_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}
                @if($movement->actor) · {{ $movement->actor->name }} @endif
                @if($movementRemarks['notes'] ?? null) · {{ $movementRemarks['notes'] }} @endif
                @if(filled($movementRemarks['inspection_notes'] ?? null) && ($movementRemarks['inspection_notes'] ?? null) !== ($movementRemarks['notes'] ?? null))
                    · Inspection: {{ $movementRemarks['inspection_notes'] }}
                @endif
                @if($movementRemarks['early_return_notes'] ?? null) · Early return: {{ $movementRemarks['early_return_notes'] }} @endif
            </li>
        @endforeach
    </ul>
@endif
@if($item->incidents->isNotEmpty())
    <strong>Incident history</strong>
    <ul>
        @foreach($item->incidents->sortByDesc('occurred_at') as $incident)
            <li>
                {{ $incident->type }} · {{ $incident->quantity }}
                · {{ $incident->occurred_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}
                @if(filled($incident->details)) · {{ $incident->details }} @endif
                @if($incident->recovered_quantity > 0) · {{ $incident->recovered_quantity }} recovered @endif
                @if($incident->resolved_at)
                    · Resolved {{ $incident->resolved_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}
                    @if($incident->resolver) by {{ $incident->resolver->name }} @endif
                @else
                    · Unresolved
                @endif
            </li>
        @endforeach
    </ul>
@endif
