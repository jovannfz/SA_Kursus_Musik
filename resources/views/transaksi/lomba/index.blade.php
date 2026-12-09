<x-layouts.app title="Lomba Musik" header="Transaksi — Lomba Musik">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('transaksi.lomba.index')"
            :createRoute="route('transaksi.lomba.create')"
            createLabel="Tambah Data Lomba"
            :search="$search"
            placeholder="Cari nama lomba, siswa, atau prestasi..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Nama Lomba</th>
                        <th class="px-4 py-3 font-semibold">Siswa Peserta</th>
                        <th class="px-4 py-3 font-semibold">Alat Musik / Kategori</th>
                        <th class="px-4 py-3 font-semibold">Prestasi</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($lombas as $lomba)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $lomba->tanggal_lomba->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $lomba->nama_lomba }}</div>
                                <div class="text-xs text-slate-500">{{ $lomba->lokasi ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $lomba->siswa->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="text-slate-800">{{ $lomba->alatMusik->nama_alat ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $lomba->kategori ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge type="success">{{ $lomba->prestasi }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('transaksi.lomba.edit', $lomba) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('transaksi.lomba.destroy', $lomba) }}', '{{ addslashes($lomba->nama_lomba) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data lomba musik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $lombas->links() }}
        </div>
    </div>
</x-layouts.app>
