<x-layouts.app title="Laporan" header="Laporan & Rekapitulasi">
    <div class="space-y-6">
        <!-- Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5 print:hidden">
            <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label for="jenis" class="block text-xs font-medium text-slate-600 mb-1">Jenis Laporan</label>
                    <select name="jenis" id="jenis" onchange="this.form.submit()"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                        @foreach ($jenisList as $key => $label)
                            <option value="{{ $key }}" {{ $jenis === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tanggal_mulai" class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $tanggalMulai }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $tanggalSelesai }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                @if (in_array($jenis, ['instruktur', 'siswa', 'kelas', 'pembayaran']))
                    <div>
                        <label for="status" class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                        <select name="status" id="status"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                            <option value="">-- Semua Status --</option>
                            @if ($jenis === 'pembayaran')
                                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="belum_lunas" {{ $status === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            @elseif ($jenis === 'kelas')
                                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            @else
                                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            @endif
                        </select>
                    </div>
                @endif

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer">
                        Tampilkan
                    </button>
                    <a href="{{ route('laporan.index', ['jenis' => $jenis]) }}"
                       class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium">
                        Atur Ulang
                    </a>
                </div>
            </form>
        </div>

        <!-- Report Table Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">{{ $judulLaporan }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Total data: {{ $data->count() }} baris</p>
                </div>

                <div class="flex items-center gap-2 print:hidden">
                    <button type="button"
                            onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium cursor-pointer">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak</span>
                    </button>
                    <a href="{{ route('laporan.pdf', request()->query()) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium">
                        <i data-lucide="file-down" class="w-4 h-4"></i>
                        <span>Ekspor PDF</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                @include('laporan._table', ['jenis' => $jenis, 'data' => $data])
            </div>
        </div>
    </div>
</x-layouts.app>
