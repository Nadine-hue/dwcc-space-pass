<details class="sp-card" @if(old('accountability_action') === 'recover-'.$incident->id) open @endif>
    <summary>Record Recovery · {{ $incident->quantity - $incident->recovered_quantity }} outstanding</summary>
    @if(($options['mode'] === 'component' && ! $options['component'])
        || (in_array($options['mode'], ['individual', 'set'], true) && $options['choices']->isEmpty()))
        <p class="sp-form-note">No eligible original identity is recorded. Review the loss and inventory records before reconciling recovery.</p>
    @elseif($options['mode'] === 'set')
        @foreach($options['choices'] as $key => $choice)
            @include('equipment-accountability.recovery-form', ['setKey' => $key, 'set' => $choice])
        @endforeach
    @else
        @include('equipment-accountability.recovery-form', ['setKey' => null, 'set' => null])
    @endif
</details>
