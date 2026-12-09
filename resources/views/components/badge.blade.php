@props(['type' => 'default'])

@php
    $styles = [
        'success' => 'bg-emerald-50 text-emerald-700',
        'danger' => 'bg-red-50 text-red-700',
        'warning' => 'bg-amber-50 text-amber-700',
        'info' => 'bg-blue-50 text-blue-600',
        'default' => 'bg-slate-100 text-slate-600',
    ];
    $class = $styles[$type] ?? $styles['default'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {$class}"]) }}>
    {{ $slot }}
</span>
