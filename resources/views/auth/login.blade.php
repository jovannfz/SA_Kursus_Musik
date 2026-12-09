<x-layouts.guest title="Masuk Admin">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto">
                <i data-lucide="music" class="w-6 h-6"></i>
            </div>
            <h1 class="text-xl font-bold text-slate-900">SA Kursus Musik</h1>
            <p class="text-sm text-slate-500">Masuk ke Sistem Administrasi Kursus Musik</p>
        </div>

        @if (session('success'))
            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <x-form-input
                name="email"
                label="Email Admin"
                type="email"
                placeholder="admin@sakursusmusik.id"
                :required="true"
                autofocus
            />

            <x-form-input
                name="password"
                label="Kata Sandi"
                type="password"
                placeholder="••••••••"
                :required="true"
            />

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition-colors shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>Masuk</span>
            </button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-400">
            Demo Admin: <span class="text-slate-600 font-medium">admin@sakursusmusik.id</span> / <span class="text-slate-600 font-medium">password</span>
        </div>
    </div>
</x-layouts.guest>
