@props(['variant' => 'primary', 'type' => 'button'])
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'sp-button sp-button-'.$variant]) }}>{{ $slot }}</button>
