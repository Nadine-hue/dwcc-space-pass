@props(['title', 'description'])
<div {{ $attributes->merge(['class' => 'sp-empty']) }}>
    <div class="sp-empty-icon" aria-hidden="true">○</div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
</div>
