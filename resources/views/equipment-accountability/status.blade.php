<span @class(['sp-badge', 'sp-badge-'.($accountability['tone'] ?? 'neutral') => ($accountability['tone'] ?? 'neutral') !== 'neutral'])>
    {{ $accountability['label'] }}
</span>
@if(($accountability['unconfirmedOutstanding'] ?? 0) > 0 && ($accountability['confirmedOutstanding'] ?? 0) > 0)
    <small>{{ $accountability['confirmedOutstanding'] }} confirmed · {{ $accountability['unconfirmedOutstanding'] }} unconfirmed</small>
@elseif(($accountability['overdue'] ?? false) && ($accountability['unconfirmedOutstanding'] ?? 0) > 0)
    <small>Collection not confirmed</small>
@endif
