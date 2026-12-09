<x-layouts.app title="Data Hari" header="Data Master — Hari">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.hari.index')"
            :createRoute="route('master.hari.create')"
            createLabel="Tambah Hari"
            :search="$search"
            placeholder="Cari nama hari..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Urutan</th>
                        <th class="px-4 py-3 font-semibold">Nama Hari</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($haris as $hari)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $hari->urutan }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $hari->nama_hari }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.hari.edit', $hari) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.hari.destroy', $hari) }}', '{{ addslashes($hari->nama_hari) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-slate-500">Data hari belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $haris->links() }}
        </div>
    </div>
</x-layouts.app>
