<x-layouts.app title="Data Instruktur" header="Data Master — Instruktur">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.instruktur.index')"
            :createRoute="route('master.instruktur.create')"
            createLabel="Tambah Instruktur"
            :search="$search"
            placeholder="Cari kode, nama, atau spesialisasi..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Nama Instruktur</th>
                        <th class="px-4 py-3 font-semibold">Spesialisasi</th>
                        <th class="px-4 py-3 font-semibold">No. Telepon</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($instrukturs as $ins)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $ins->kode_instruktur }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $ins->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $ins->email ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $ins->spesialisasi }}</td>
                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $ins->no_telepon }}</td>
                            <td class="px-4 py-3">
                                <x-badge :type="$ins->status === 'aktif' ? 'success' : 'default'">
                                    {{ ucfirst($ins->status) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.instruktur.show', $ins) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('master.instruktur.edit', $ins) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.instruktur.destroy', $ins) }}', '{{ addslashes($ins->nama) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Data instruktur belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $instrukturs->links() }}
        </div>
    </div>
</x-layouts.app>
