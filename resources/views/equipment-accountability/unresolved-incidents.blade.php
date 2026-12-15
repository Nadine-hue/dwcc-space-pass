@foreach($incidents as $incident)
    <p>
        {{ $item->resource?->name }} — {{ $incident->type === 'Lost' ? max(0, $incident->quantity - $incident->recovered_quantity) : $incident->quantity }}
        {{ $incident->type === 'Lost' ? 'lost' : 'damaged' }}
        @if(filled($incident->details))
            <br><small>Remarks: {{ $incident->details }}</small>
        @endif
    </p>
@endforeach
