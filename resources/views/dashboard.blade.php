<x-layouts.app title="Beranda" header="Beranda" subtitle="Selamat datang di Sistem Administrasi Kursus Musik">
    <!-- Statistik Data -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <x-stat-card
            title="Total Instruktur"
            :value="$stats['total_instruktur']"
            icon="users"
            color="blue"
            :href="route('master.instruktur.index')"
        />
        <x-stat-card
            title="Total Siswa"
            :value="$stats['total_siswa']"
            icon="graduation-cap"
            color="purple"
            :href="route('master.siswa.index')"
        />
        <x-stat-card
            title="Total Kelas"
            :value="$stats['total_kelas']"
            icon="layout-grid"
            color="emerald"
            :href="route('transaksi.kelas.index')"
        />
        <x-stat-card
            title="Total Ruangan"
            :value="$stats['total_ruangan']"
            icon="home"
            color="amber"
            :href="route('master.ruangan.index')"
        />
    </div>

    <!-- Jadwal Kursus Hari Ini -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Jadwal Kursus Hari Ini</h2>
                    <p class="text-xs text-slate-400">Hari {{ $hariIni->nama_hari ?? '-' }}</p>
                </div>
            </div>
            <a href="{{ route('transaksi.kelas.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold transition-colors">
                <span>Lihat Semua Kelas</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-100">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Kelas</th>
                        <th class="px-5 py-3">Instruktur</th>
                        <th class="px-5 py-3">Ruangan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jadwalHariIni as $kelas)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-800">
                                {{ $kelas->jam->rentang_waktu ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $kelas->nama_kelas }}</div>
                                <div class="text-xs text-slate-400">{{ $kelas->alatMusik->nama_alat ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $kelas->instruktur->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $kelas->ruangan->nama_ruangan ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('transaksi.kelas.show', $kelas) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <div class="flex flex-col items-center justify-center gap-2.5">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center">
                                        <i data-lucide="calendar-x" class="w-6 h-6"></i>
                                    </div>
                                    <p class="text-sm text-slate-500">
                                        Tidak ada jadwal kursus aktif untuk hari {{ strtolower($hariIni->nama_hari ?? 'ini') }}.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900">Transaksi Terbaru</h2>
            </div>
            <a href="{{ route('transaksi.pembayaran.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold transition-colors">
                <span>Lihat Semua Pembayaran</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-100">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Nama Siswa</th>
                        <th class="px-5 py-3">Jenis Transaksi</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksiTerbaru as $trx)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                {{ $trx->tanggal_bayar->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">
                                {{ $trx->siswa->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $trx->jenis_pembayaran }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($trx->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('transaksi.pembayaran.show', $trx) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700">
                                    <span>Detail</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">
                                Belum ada transaksi pembayaran tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
