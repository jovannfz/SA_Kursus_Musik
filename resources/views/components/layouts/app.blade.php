<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Beranda' }} — SA Kursus Musik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-[#F4F7FE] text-slate-900 antialiased"
      x-data="{
          sidebarOpen: false,
          deleteModalOpen: false,
          deleteAction: '',
          deleteItemName: '',
          openDeleteModal(action, name) {
              this.deleteAction = action;
              this.deleteItemName = name;
              this.deleteModalOpen = true;
          },
          confirmModalOpen: false,
          confirmTitle: 'Konfirmasi',
          confirmMessage: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
          confirmButtonText: 'Ya, Lanjutkan',
          confirmVariant: 'primary',
          pendingForm: null,
          openConfirmModal(form, options = {}) {
              this.pendingForm = form;
              this.confirmTitle = options.title || 'Konfirmasi';
              this.confirmMessage = options.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
              this.confirmButtonText = options.button || 'Ya, Lanjutkan';
              this.confirmVariant = options.variant || 'primary';
              this.confirmModalOpen = true;
          },
          submitConfirmedForm() {
              this.confirmModalOpen = false;
              if (this.pendingForm) {
                  const form = this.pendingForm;
                  this.pendingForm = null;
                  form.submit();
              }
          },
          helpModalOpen: false,
          helpTab: 'ringkasan'
      }"
      @open-confirm-modal.window="openConfirmModal($event.detail.form, $event.detail)"
      @keydown.escape.window="confirmModalOpen = false; deleteModalOpen = false; helpModalOpen = false">

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-xs lg:hidden"
             x-cloak></div>

        <!-- Sidebar (Clean White) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/70 text-slate-700 flex flex-col justify-between transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto shrink-0 relative">

            <div class="relative z-10 flex flex-col flex-1 min-h-0">
                <!-- Brand Header -->
                <div class="pt-6 pb-4 px-5 flex items-center justify-between lg:justify-center">
                    <a href="{{ route('dashboard') }}" class="flex flex-col items-center text-center gap-1">
                        <i data-lucide="music" class="w-8 h-8 text-blue-600"></i>
                        <div class="mt-1">
                            <span class="block text-base font-bold tracking-tight text-slate-900 leading-tight">SA Kursus Musik</span>
                            <span class="block text-[11px] text-slate-400 font-medium mt-0.5">Sistem Administrasi</span>
                        </div>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-700 p-1">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 overflow-y-auto pr-3.5 py-4 space-y-1.5 text-sm">
                    <!-- 1. Beranda -->
                    <a href="{{ route('dashboard') }}"
                       class="relative flex items-center gap-3 pl-5 pr-3.5 py-2.5 rounded-r-xl font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        @if (request()->routeIs('dashboard'))
                            <span class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-blue-600 rounded-r-full"></span>
                        @endif
                        <i data-lucide="home" class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                        <span>Beranda</span>
                    </a>

                    <!-- 2. Data Master (Dropdown) -->
                    @php
                        $masterActive = request()->routeIs('master.*');
                    @endphp
                    <div x-data="{ open: {{ $masterActive ? 'true' : 'false' }} }" class="space-y-1">
                        <button @click="open = !open"
                                type="button"
                                class="relative w-full flex items-center justify-between pl-5 pr-3.5 py-2.5 rounded-r-xl font-medium transition-colors cursor-pointer {{ $masterActive ? 'bg-blue-50/70 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            @if ($masterActive)
                                <span class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-blue-600 rounded-r-full"></span>
                            @endif
                            <span class="flex items-center gap-3">
                                <i data-lucide="database" class="w-4 h-4 shrink-0 {{ $masterActive ? 'text-blue-600' : 'text-slate-400' }}"></i>
                                <span>Data Master</span>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-90 text-blue-600' : ''"></i>
                        </button>

                        <div x-show="open" x-collapse x-cloak class="pl-4 space-y-1 pt-0.5">
                            <a href="{{ route('master.instruktur.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.instruktur.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="user-check" class="w-4 h-4 shrink-0"></i>
                                <span>Instruktur</span>
                            </a>
                            <a href="{{ route('master.siswa.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.siswa.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                                <span>Siswa</span>
                            </a>
                            <a href="{{ route('master.alat-musik.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.alat-musik.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="guitar" class="w-4 h-4 shrink-0"></i>
                                <span>Alat Musik</span>
                            </a>
                            <a href="{{ route('master.hari.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.hari.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="calendar" class="w-4 h-4 shrink-0"></i>
                                <span>Hari</span>
                            </a>
                            <a href="{{ route('master.ruangan.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.ruangan.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="door-open" class="w-4 h-4 shrink-0"></i>
                                <span>Ruangan</span>
                            </a>
                            <a href="{{ route('master.biaya.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.biaya.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i>
                                <span>Biaya</span>
                            </a>
                            <a href="{{ route('master.jam.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('master.jam.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="clock" class="w-4 h-4 shrink-0"></i>
                                <span>Jam</span>
                            </a>
                        </div>
                    </div>

                    <!-- 3. Transaksi (Dropdown) -->
                    @php
                        $transaksiActive = request()->routeIs('transaksi.*');
                    @endphp
                    <div x-data="{ open: {{ $transaksiActive ? 'true' : 'false' }} }" class="space-y-1">
                        <button @click="open = !open"
                                type="button"
                                class="relative w-full flex items-center justify-between pl-5 pr-3.5 py-2.5 rounded-r-xl font-medium transition-colors cursor-pointer {{ $transaksiActive ? 'bg-blue-50/70 text-blue-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            @if ($transaksiActive)
                                <span class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-blue-600 rounded-r-full"></span>
                            @endif
                            <span class="flex items-center gap-3">
                                <i data-lucide="arrow-left-right" class="w-4 h-4 shrink-0 {{ $transaksiActive ? 'text-blue-600' : 'text-slate-400' }}"></i>
                                <span>Transaksi</span>
                            </span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-90 text-blue-600' : ''"></i>
                        </button>

                        <div x-show="open" x-collapse x-cloak class="pl-4 space-y-1 pt-0.5">
                            <a href="{{ route('transaksi.kelas.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('transaksi.kelas.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="book-open" class="w-4 h-4 shrink-0"></i>
                                <span>Pembuatan Kelas</span>
                            </a>
                            <a href="{{ route('transaksi.penilaian.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('transaksi.penilaian.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                                <span>Penilaian Kelas</span>
                            </a>
                            <a href="{{ route('transaksi.pembayaran.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('transaksi.pembayaran.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="credit-card" class="w-4 h-4 shrink-0"></i>
                                <span>Pembayaran</span>
                            </a>
                            <a href="{{ route('transaksi.sertifikat.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('transaksi.sertifikat.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="award" class="w-4 h-4 shrink-0"></i>
                                <span>Pembuatan Sertifikat</span>
                            </a>
                            <a href="{{ route('transaksi.lomba.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->routeIs('transaksi.lomba.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i data-lucide="trophy" class="w-4 h-4 shrink-0"></i>
                                <span>Lomba Musik</span>
                            </a>
                        </div>
                    </div>

                    <!-- 4. Laporan -->
                    <a href="{{ route('laporan.index') }}"
                       class="relative flex items-center gap-3 pl-5 pr-3.5 py-2.5 rounded-r-xl font-medium transition-colors {{ request()->routeIs('laporan.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        @if (request()->routeIs('laporan.*'))
                            <span class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-blue-600 rounded-r-full"></span>
                        @endif
                        <i data-lucide="file-text" class="w-4 h-4 shrink-0 {{ request()->routeIs('laporan.*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>

            <!-- 5. User Dropdown -->
            <div class="relative z-10 p-3.5 border-t border-slate-100">
                <div x-data="{ userOpen: false }" class="relative">
                    <button @click="userOpen = !userOpen"
                            type="button"
                            class="w-full flex items-center justify-between gap-2.5 bg-white border border-slate-200/80 pl-2 pr-3 py-2 rounded-xl shadow-2xs hover:bg-slate-50 transition-colors cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->name ?? 'Administrator' }}</span>
                        </div>
                        <i data-lucide="chevron-up" class="w-3.5 h-3.5 text-slate-400 shrink-0 transition-transform duration-200" :class="userOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="userOpen"
                         @click.away="userOpen = false"
                         x-transition
                         x-cloak
                         class="absolute bottom-full left-0 right-0 mb-2 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-40">
                        <div class="px-3.5 py-2 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                        <form method="POST"
                              action="{{ route('logout') }}"
                              data-confirm
                              data-confirm-title="Konfirmasi Keluar"
                              data-confirm-message="Apakah Anda yakin ingin keluar dari sistem?"
                              data-confirm-button="Ya, Keluar"
                              data-confirm-variant="danger">
                            @csrf
                            <button type="submit"
                                    @click="userOpen = false"
                                    class="w-full flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar (Clean, airy, matching screenshot) -->
            <header class="px-4 sm:px-6 lg:px-8 pt-5 pb-2 flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <button @click="sidebarOpen = true"
                            type="button"
                            class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 shadow-2xs">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                            {{ $header ?? ($title ?? 'Beranda') }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            {{ $subtitle ?? 'Sistem Administrasi Kursus Musik' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <!-- Date Pill -->
                    <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-slate-600 bg-white border border-slate-200/80 px-3.5 py-2 rounded-full shadow-2xs">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <!-- Help Button -->
                    <button type="button"
                            @click="helpModalOpen = true"
                            title="Bantuan & Tutorial"
                            class="flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-white border border-slate-200/80 px-3 sm:px-3.5 py-2 rounded-full shadow-2xs hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-colors cursor-pointer">
                        <i data-lucide="help-circle" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span class="hidden sm:inline">Bantuan</span>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5 max-w-7xl w-full mx-auto space-y-5">
                <!-- Flash Notifications -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-600 hover:text-emerald-800 cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-red-50 border border-red-200/80 text-red-800 text-sm shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-red-600 hover:text-red-800 cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-red-50 border border-red-200/80 text-red-800 text-sm space-y-1 shadow-2xs">
                        <div class="flex items-center gap-2 font-semibold">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                            <span>Terjadi kesalahan validasi input:</span>
                        </div>
                        <ul class="list-disc list-inside pl-1 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Global Delete Confirmation Modal -->
    <div x-show="deleteModalOpen"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
         x-cloak>
        <div @click.away="deleteModalOpen = false"
             class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-100 p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Konfirmasi Hapus Data</h3>
                    <p class="text-sm text-slate-600 mt-1">
                        Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-900" x-text="deleteItemName"></span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button"
                        @click="deleteModalOpen = false"
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <form :action="deleteAction" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Global Action Confirmation Modal -->
    <div x-show="confirmModalOpen"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
         x-cloak>
        <div @click.away="confirmModalOpen = false"
             class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-100 p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
                     :class="confirmVariant === 'danger' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600'">
                    <i x-show="confirmVariant === 'danger'" data-lucide="alert-triangle" class="w-5 h-5"></i>
                    <i x-show="confirmVariant !== 'danger'" data-lucide="help-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-slate-900" x-text="confirmTitle"></h3>
                    <p class="text-sm text-slate-600 mt-1" x-text="confirmMessage"></p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button"
                        @click="confirmModalOpen = false"
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        @click="submitConfirmedForm()"
                        :class="confirmVariant === 'danger' ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700'"
                        class="px-4 py-2 text-sm font-medium text-white rounded-xl transition-colors cursor-pointer"
                        x-text="confirmButtonText">
                </button>
            </div>
        </div>
    </div>

    <!-- Global Help & Tutorial Modal -->
    <div x-show="helpModalOpen"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
         x-cloak>
        <div @click.away="helpModalOpen = false"
             class="w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden flex flex-col max-h-[85vh]">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 bg-slate-50/60">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <i data-lucide="book-open-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pusat Bantuan &amp; Tutorial</h3>
                        <p class="text-xs text-slate-500">Panduan fungsi dan cara menggunakan SA Kursus Musik</p>
                    </div>
                </div>
                <button type="button"
                        @click="helpModalOpen = false"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Tabs -->
            <div class="px-6 pt-3 border-b border-slate-100 flex items-center gap-2 bg-white">
                <button type="button"
                        @click="helpTab = 'ringkasan'"
                        :class="helpTab === 'ringkasan' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="pb-2.5 px-2 text-xs sm:text-sm border-b-2 transition-colors cursor-pointer">
                    Ringkasan Fungsi
                </button>
                <button type="button"
                        @click="helpTab = 'tutorial'"
                        :class="helpTab === 'tutorial' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="pb-2.5 px-2 text-xs sm:text-sm border-b-2 transition-colors cursor-pointer">
                    Tutorial Penggunaan
                </button>
                <button type="button"
                        @click="helpTab = 'tips'"
                        :class="helpTab === 'tips' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="pb-2.5 px-2 text-xs sm:text-sm border-b-2 transition-colors cursor-pointer">
                    Panduan &amp; Keamanan
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 overflow-y-auto space-y-4 text-sm text-slate-600">
                <!-- Tab 1: Ringkasan Fungsi -->
                <div x-show="helpTab === 'ringkasan'" class="space-y-3">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900">1. Beranda</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Menampilkan ringkasan statistik jumlah instruktur, siswa, kelas, dan ruangan, serta jadwal kursus hari ini dan transaksi pembayaran terbaru.
                            </p>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="database" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900">2. Data Master</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Mengelola data referensi utama sistem: <strong>Instruktur</strong>, <strong>Siswa</strong>, <strong>Alat Musik</strong>, <strong>Hari</strong>, <strong>Ruangan</strong>, <strong>Biaya</strong>, dan <strong>Jam</strong> kursus.
                            </p>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900">3. Transaksi</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Mengelola operasional harian: <strong>Pembuatan Kelas</strong>, <strong>Penilaian Kelas</strong>, pencatatan <strong>Pembayaran</strong>, penerbitan <strong>Sertifikat</strong>, serta pendaftaran <strong>Lomba Musik</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900">4. Laporan</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Menyaring, meninjau, dan mencetak laporan aktivitas maupun keuangan kursus dalam format siap cetak/PDF.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Tutorial Penggunaan -->
                <div x-show="helpTab === 'tutorial'" class="space-y-3" x-cloak>
                    <ol class="space-y-3">
                        <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <h4 class="font-semibold text-slate-900">Siapkan Data Master</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Buka menu <strong>Data Master</strong>, lalu tambahkan data <em>Alat Musik</em>, <em>Hari</em>, <em>Jam</em>, <em>Ruangan</em>, <em>Biaya</em>, <em>Instruktur</em>, dan <em>Siswa</em> terlebih dahulu.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <div>
                                <h4 class="font-semibold text-slate-900">Buat Jadwal &amp; Kelas Kursus</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Masuk ke <strong>Transaksi &rarr; Pembuatan Kelas</strong>, klik tambah kelas, lalu pilih siswa, instruktur, alat musik, hari, jam, dan ruangan yang tersedia.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <div>
                                <h4 class="font-semibold text-slate-900">Catat Pembayaran Siswa</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Buka <strong>Transaksi &rarr; Pembayaran</strong> untuk mencatat tagihan/pelunasan kursus dan mencetak faktur pembayaran.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">4</span>
                            <div>
                                <h4 class="font-semibold text-slate-900">Input Nilai &amp; Terbitkan Sertifikat</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Catat hasil belajar di <strong>Penilaian Kelas</strong>, kemudian terbitkan sertifikat kelulusan melalui menu <strong>Pembuatan Sertifikat</strong>.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">5</span>
                            <div>
                                <h4 class="font-semibold text-slate-900">Pantau &amp; Cetak Laporan</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                    Buka menu <strong>Laporan</strong>, tentukan filter tanggal atau jenis data, lalu ekspor/cetak sesuai kebutuhan administrasi.
                                </p>
                            </div>
                        </li>
                    </ol>
                </div>

                <!-- Tab 3: Tips & Keamanan -->
                <div x-show="helpTab === 'tips'" class="space-y-3" x-cloak>
                    <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-100 flex items-start gap-3">
                        <i data-lucide="shield-check" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="font-semibold text-slate-900">Konfirmasi Aksi Krusial</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Setiap tombol penting seperti <strong>Simpan</strong>, <strong>Perbarui</strong>, <strong>Hapus</strong>, dan <strong>Keluar</strong> akan menampilkan dialog konfirmasi terlebih dahulu agar tidak terjadi kesalahan klik.
                            </p>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <i data-lucide="search" class="w-5 h-5 text-slate-600 shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="font-semibold text-slate-900">Pencarian Cepat</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Gunakan kolom pencarian di bagian atas setiap tabel untuk mencari nama siswa, instruktur, nomor invoice, atau data lainnya dengan cepat.
                            </p>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                        <i data-lucide="user-cog" class="w-5 h-5 text-slate-600 shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="font-semibold text-slate-900">Menu Akun &amp; Keluar</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Klik tombol profil <strong>Administrator</strong> di pojok kiri bawah sidebar untuk melihat detail akun yang sedang masuk atau keluar dari sistem.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-end">
                <button type="button"
                        @click="helpModalOpen = false"
                        class="px-4 py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.hasAttribute('data-confirm')) return;

            event.preventDefault();
            window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                detail: {
                    form,
                    title: form.getAttribute('data-confirm-title'),
                    message: form.getAttribute('data-confirm-message'),
                    button: form.getAttribute('data-confirm-button'),
                    variant: form.getAttribute('data-confirm-variant'),
                }
            }));
        });
    </script>
</body>
</html>
