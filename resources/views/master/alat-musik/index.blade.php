<x-layouts.app title="Data Alat Musik" header="Data Master — Alat Musik">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.alat-musik.index')"
            :createRoute="route('master.alat-musik.create')"
            createLabel="Tambah Alat Musik"
            :search="$search"
            placeholder="Cari kode, nama alat, atau kategori..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Alat Musik</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($alatMusiks as $alat)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $alat->kode_alat }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $alat->nama_alat }}</td>
                            <td class="px-4 py-3">
                                <x-badge type="info">{{ $alat->kategori }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $alat->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.alat-musik.edit', $alat) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.alat-musik.destroy', $alat) }}', '{{ addslashes($alat->nama_alat) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Data alat musik belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $alatMusiks->links() }}
        </div>
    </div>
</x-layouts.app>
