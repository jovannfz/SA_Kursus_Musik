<x-layouts.app title="Pembuatan Kelas" header="Transaksi — Pembuatan Kelas">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('transaksi.kelas.index')"
            :createRoute="route('transaksi.kelas.create')"
            createLabel="Buat Kelas Baru"
            :search="$search"
            placeholder="Cari kode, nama kelas, atau instruktur..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Kelas</th>
                        <th class="px-4 py-3 font-semibold">Instruktur</th>
                        <th class="px-4 py-3 font-semibold">Jadwal & Ruangan</th>
                        <th class="px-4 py-3 font-semibold">Siswa</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kelasList as $k)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $k->kode_kelas }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $k->nama_kelas }}</div>
                                <div class="text-xs text-slate-500">{{ $k->alatMusik->nama_alat ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $k->instruktur->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="text-slate-800">{{ $k->hari->nama_hari ?? '-' }}, {{ $k->jam->rentang_waktu ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $k->ruangan->nama_ruangan ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">
                                <x-badge type="info">{{ $k->siswas->count() }} siswa</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :type="$k->status === 'aktif' ? 'success' : ($k->status === 'selesai' ? 'info' : 'default')">
                                    {{ ucfirst($k->status) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('transaksi.kelas.show', $k) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('transaksi.kelas.edit', $k) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('transaksi.kelas.destroy', $k) }}', '{{ addslashes($k->nama_kelas) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada kelas yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $kelasList->links() }}
        </div>
    </div>
</x-layouts.app>
