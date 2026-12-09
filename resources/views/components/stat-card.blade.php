@props([
    'title',
    'value',
    'icon' => 'box',
    'color' => 'blue',
    'href' => '#',
])

@php
    $colors = [
        'blue' => [
            'icon' => 'bg-blue-50 text-blue-600',
            'arrow' => 'bg-blue-50/80 text-blue-500 group-hover:bg-blue-100',
        ],
        'purple' => [
            'icon' => 'bg-purple-50 text-purple-600',
            'arrow' => 'bg-purple-50/80 text-purple-500 group-hover:bg-purple-100',
        ],
        'emerald' => [
            'icon' => 'bg-emerald-50 text-emerald-600',
            'arrow' => 'bg-emerald-50/80 text-emerald-500 group-hover:bg-emerald-100',
        ],
        'amber' => [
            'icon' => 'bg-amber-50 text-amber-600',
            'arrow' => 'bg-amber-50/80 text-amber-500 group-hover:bg-amber-100',
        ],
    ];
    $palette = $colors[$color] ?? $colors['blue'];
@endphp

<a href="{{ $href }}"
   class="group bg-white rounded-2xl border border-slate-100 p-5 shadow-xs hover:shadow-sm transition-shadow flex items-center justify-between gap-3">
    <div class="flex items-center gap-4 min-w-0">
        <div class="w-12 h-12 rounded-xl {{ $palette['icon'] }} flex items-center justify-center shrink-0">
            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-slate-500 truncate">{{ $title }}</p>
            <p class="text-2xl font-bold text-slate-900 mt-0.5 leading-tight">{{ $value }}</p>
        </div>
    </div>
    <div class="w-7 h-7 rounded-full {{ $palette['arrow'] }} flex items-center justify-center shrink-0 transition-colors">
        <i data-lucide="chevron-right" class="w-4 h-4"></i>
    </div>
</a>
