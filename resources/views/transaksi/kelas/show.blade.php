<x-layouts.app title="Detail Kelas" header="Detail Kelas Kursus">
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs font-medium text-blue-600">{{ $kelas->kode_kelas }}</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $kelas->nama_kelas }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge :type="$kelas->status === 'aktif' ? 'success' : 'default'">
                        {{ ucfirst($kelas->status) }}
                    </x-badge>
                    <a href="{{ route('transaksi.penilaian.create', ['kelas_id' => $kelas->id]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-emerald-600 text-white hover:bg-emerald-700">
                        Input Nilai
                    </a>
                    <a href="{{ route('transaksi.kelas.edit', $kelas) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-600 text-white hover:bg-blue-700">
                        Edit
                    </a>
                    <a href="{{ route('transaksi.kelas.index') }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">
                        Kembali
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Instruktur</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $kelas->instruktur->nama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Alat Musik</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $kelas->alatMusik->nama_alat ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jadwal</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ ($kelas->hari->nama_hari ?? '-') . ', ' . ($kelas->jam->rentang_waktu ?? '-') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Ruangan</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $kelas->ruangan->nama_ruangan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Biaya Paket</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">
                        {{ $kelas->biaya ? $kelas->biaya->nama_biaya . ' (Rp ' . number_format($kelas->biaya->nominal, 0, ',', '.') . ')' : '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Mulai</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $kelas->tanggal_mulai->format('d/m/Y') }}</dd>
                </div>
                @if ($kelas->keterangan)
                    <div class="sm:col-span-3">
                        <dt class="text-xs text-slate-500">Keterangan</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $kelas->keterangan }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Daftar Siswa Peserta ({{ $kelas->siswas->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Nama Siswa</th>
                            <th class="px-6 py-3">No. Telepon</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kelas->siswas as $siswa)
                            <tr>
                                <td class="px-6 py-3 font-medium">{{ $siswa->kode_siswa }}</td>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $siswa->nama }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $siswa->no_telepon }}</td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('master.siswa.show', $siswa) }}" class="text-xs text-blue-600 hover:underline">Lihat Profil</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-slate-500">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
