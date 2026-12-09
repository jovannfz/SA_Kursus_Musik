<x-layouts.app title="Data Ruangan" header="Data Master — Ruangan">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.ruangan.index')"
            :createRoute="route('master.ruangan.create')"
            createLabel="Tambah Ruangan"
            :search="$search"
            placeholder="Cari kode, nama ruangan, atau fasilitas..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Ruangan</th>
                        <th class="px-4 py-3 font-semibold">Kapasitas</th>
                        <th class="px-4 py-3 font-semibold">Fasilitas</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($ruangans as $ruang)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $ruang->kode_ruangan }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $ruang->nama_ruangan }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $ruang->kapasitas }} orang</td>
                            <td class="px-4 py-3 text-slate-600">{{ $ruang->fasilitas ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <x-badge :type="$ruang->status === 'tersedia' ? 'success' : 'warning'">
                                    {{ ucfirst($ruang->status) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.ruangan.edit', $ruang) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.ruangan.destroy', $ruang) }}', '{{ addslashes($ruang->nama_ruangan) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Data ruangan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $ruangans->links() }}
        </div>
    </div>
</x-layouts.app>
