@props([
    'variant' => 'info',
])

@php
    $classes = match ($variant) {
        'error'   => 'alert-error',
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        default   => 'alert bg-blue-50 border-blue-200 text-blue-800',
    };
@endphp

<div {{ $attributes->merge(['class' => $classes, 'role' => 'alert']) }}>
    {{ $slot }}
</div>
