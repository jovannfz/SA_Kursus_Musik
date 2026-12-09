@props([
    'searchRoute',
    'createRoute' => null,
    'createLabel' => 'Tambah Data',
    'search' => '',
    'placeholder' => 'Cari data...',
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <form method="GET" action="{{ $searchRoute }}" class="flex items-center gap-2 w-full sm:max-w-sm">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="{{ $placeholder }}"
                   class="w-full pl-10 pr-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>
        <button type="submit"
                class="px-4 py-2 text-sm font-medium rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 transition-colors cursor-pointer">
            Cari
        </button>
        @if ($search)
            <a href="{{ $searchRoute }}"
               class="px-3 py-2 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
                Atur Ulang
            </a>
        @endif
    </form>

    @if ($createRoute)
        <a href="{{ $createRoute }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition-colors shadow-xs shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>{{ $createLabel }}</span>
        </a>
    @endif
</div>
