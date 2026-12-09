<x-layouts.app title="Data Biaya" header="Data Master — Biaya">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.biaya.index')"
            :createRoute="route('master.biaya.create')"
            createLabel="Tambah Biaya"
            :search="$search"
            placeholder="Cari nama biaya atau kategori..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama Biaya</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Nominal</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($biayas as $biaya)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $biaya->nama_biaya }}</td>
                            <td class="px-4 py-3">
                                <x-badge type="info">{{ ucfirst($biaya->kategori) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($biaya->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $biaya->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.biaya.edit', $biaya) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.biaya.destroy', $biaya) }}', '{{ addslashes($biaya->nama_biaya) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Data biaya belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $biayas->links() }}
        </div>
    </div>
</x-layouts.app>
