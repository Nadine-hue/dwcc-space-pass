@props(['title' => null, 'description' => null])

<section {{ $attributes->merge(['class' => 'sp-card']) }}>
    @if($title)
        <div class="sp-card-heading">
            <div>
                <h2>{{ $title }}</h2>
                @if($description)<p>{{ $description }}</p>@endif
            </div>
            {{ $heading ?? '' }}
        </div>
    @endif
    {{ $slot }}
</section>
