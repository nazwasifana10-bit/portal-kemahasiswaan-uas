@props([
    'variant' => 'status',
])

@php
    $variants = [
        'status' => 'bg-surface-variant text-primary',
        'highlight' => 'bg-secondary-container text-on-secondary-container',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-error-container text-on-error-container',
    ];
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm '.($variants[$variant] ?? $variants['status'])]) }}>
    {{ $slot }}
</span>
