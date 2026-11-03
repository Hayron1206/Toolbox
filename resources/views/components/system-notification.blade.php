@props([
    'type' => 'info',
    'title' => 'Aviso',
    'message' => null,
])

<div hidden data-system-notification data-type="{{ $type }}" data-title="{{ $title }}">{{ $message ?? $slot }}</div>
