@props([
    'theme' => 'primary',
    'title' => null,
    'icon' => null,
    'padding' => 'p-4',
])

<div {{ $attributes->merge(['class' => "card card-{$theme} card-outline shadow-sm"]) }}>
    @if ($title)
        <div class="card-header">
            <h3 class="card-title">
                @if ($icon)
                    <i class="{{ $icon }} mr-2"></i>
                @endif
                {{ $title }}
            </h3>
        </div>
    @endif

    <div class="card-body {{ $padding }}">
        {{ $slot }}
    </div>
</div>
