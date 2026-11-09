@props([
    'id',
    'name',
    'accept' => null,
    'multiple' => false,
    'required' => false,
    'hidden' => false,
    'showAcceptedTypes' => true,
])

@php
    $acceptedTypes = collect(explode(',', (string) $accept))
        ->map(fn ($type) => trim($type))
        ->filter()
        ->map(fn ($type) => match ($type) {
            'image/*' => 'imagens',
            'application/pdf', '.pdf' => 'PDF',
            default => strtoupper(ltrim($type, '.')),
        })
        ->unique()
        ->values();
@endphp

<input
    type="file"
    id="{{ $id }}"
    name="{{ $name }}"
    @if ($accept) accept="{{ $accept }}" @endif
    @if ($multiple) multiple @endif
    @if ($required) required @endif
    @if ($hidden) hidden @endif
    {{ $attributes }}
>

@if ($showAcceptedTypes && $acceptedTypes->isNotEmpty())
    <small class="form-text text-muted">Formatos aceitos: {{ $acceptedTypes->join(', ') }}.</small>
@endif
