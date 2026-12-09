<x-layouts.app title="Penilaian Kelas" header="Transaksi — Penilaian Kelas">
    <div class="space-y-6">
        <!-- Filter Kelas & Daftar Siswa -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <form method="GET" action="{{ route('transaksi.penilaian.index') }}" class="flex flex-wrap items-center gap-2">
                    <select name="kelas_id"
                            onchange="this.form.submit()"
                            class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none">
                        <option value="">-- Semua Kelas --</option>
                        @foreach ($kelasList as $k)
                            <option value="{{ $k->id }}" {{ (string) $kelasId === (string) $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} ({{ $k->alatMusik->nama_alat ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama siswa..."
                           class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium text-slate-700 cursor-pointer">
                        Filter
                    </button>
                </form>

                <a href="{{ route('transaksi.penilaian.create', $kelasId ? ['kelas_id' => $kelasId] : []) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition-colors shrink-0">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Input Penilaian</span>
                </a>
            </div>

            @if ($selectedKelas)
                <div class="pt-3 border-t border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-800 mb-2">
                        Daftar Siswa di Kelas: {{ $selectedKelas->nama_kelas }} (Instruktur: {{ $selectedKelas->instruktur->nama ?? '-' }})
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($selectedKelas->siswas as $siswa)
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                                <span class="font-medium text-slate-800">{{ $siswa->nama }}</span>
                                <a href="{{ route('transaksi.penilaian.create', ['kelas_id' => $selectedKelas->id, 'siswa_id' => $siswa->id]) }}"
                                   class="text-blue-600 hover:underline font-medium">
                                    + Nilai
                                </a>
                            </div>
                        @empty
                            <span class="text-xs text-slate-500">Belum ada siswa di kelas ini.</span>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>

        <!-- Riwayat Penilaian -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-semibold text-slate-900">Riwayat Penilaian Siswa</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Siswa</th>
                            <th class="px-4 py-3 font-semibold">Kelas</th>
                            <th class="px-4 py-3 font-semibold text-center">Teknik</th>
                            <th class="px-4 py-3 font-semibold text-center">Teori</th>
                            <th class="px-4 py-3 font-semibold text-center">Nilai Akhir</th>
                            <th class="px-4 py-3 font-semibold text-center">Predikat</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                            <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($penilaians as $p)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $p->tanggal_penilaian->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $p->siswa->nama ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="text-slate-800">{{ $p->kelas->nama_kelas ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->instruktur->nama ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">{{ $p->nilai_teknik }}</td>
                                <td class="px-4 py-3 text-center">{{ $p->nilai_teori }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-slate-900">{{ $p->nilai_akhir }}</td>
                                <td class="px-4 py-3 text-center">
                                    <x-badge :type="$p->predikat === 'A' ? 'success' : ($p->predikat === 'B' ? 'info' : 'warning')">
                                        {{ $p->predikat }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $p->keterangan ?? '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('transaksi.penilaian.edit', $p) }}"
                                       class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <button type="button"
                                            @click="openDeleteModal('{{ route('transaksi.penilaian.destroy', $p) }}', 'penilaian {{ addslashes($p->siswa->nama ?? '') }}')"
                                            class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-slate-500">Belum ada data penilaian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $penilaians->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
