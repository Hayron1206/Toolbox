@props([
    'icon' => 'fas fa-toolbox',
    'title',
    'description' => null,
    'color' => 'primary',
])

<div {{ $attributes->merge(['class' => 'd-flex align-items-center mt-3 ml-3']) }}>
    <h1 class="mb-0">
        <i class="{{ $icon }} text-{{ $color }} mr-2"></i>{{ $title }}
    </h1>
</div>

@if ($description)
    <p class="text-muted mt-2 ml-3">{{ $description }}</p>
@endif
