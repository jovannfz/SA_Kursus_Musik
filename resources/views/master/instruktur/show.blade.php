<x-layouts.app title="Detail Instruktur" header="Detail Instruktur">
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs font-medium text-blue-600">{{ $instruktur->kode_instruktur }}</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $instruktur->nama }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge :type="$instruktur->status === 'aktif' ? 'success' : 'default'">
                        {{ ucfirst($instruktur->status) }}
                    </x-badge>
                    <a href="{{ route('master.instruktur.edit', $instruktur) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-600 text-white hover:bg-blue-700">
                        Edit
                    </a>
                    <a href="{{ route('master.instruktur.index') }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">
                        Kembali
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Jenis Kelamin</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $instruktur->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Spesialisasi</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $instruktur->spesialisasi }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">No. Telepon</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $instruktur->no_telepon }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $instruktur->email ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Alamat</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $instruktur->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Kelas yang Diampu</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Nama Kelas</th>
                            <th class="px-6 py-3">Alat Musik</th>
                            <th class="px-6 py-3">Jadwal</th>
                            <th class="px-6 py-3">Ruangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($instruktur->kelas as $k)
                            <tr>
                                <td class="px-6 py-3 font-medium">{{ $k->kode_kelas }}</td>
                                <td class="px-6 py-3">{{ $k->nama_kelas }}</td>
                                <td class="px-6 py-3">{{ $k->alatMusik->nama_alat ?? '-' }}</td>
                                <td class="px-6 py-3">{{ ($k->hari->nama_hari ?? '-') . ', ' . ($k->jam->rentang_waktu ?? '-') }}</td>
                                <td class="px-6 py-3">{{ $k->ruangan->nama_ruangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-slate-500">Belum ada kelas yang diampu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
