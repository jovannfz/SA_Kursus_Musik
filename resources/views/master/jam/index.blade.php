<x-layouts.app title="Data Jam" header="Data Master — Jam">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('master.jam.index')"
            :createRoute="route('master.jam.create')"
            createLabel="Tambah Jam"
            :search="$search"
            placeholder="Cari label sesi..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Label Sesi</th>
                        <th class="px-4 py-3 font-semibold">Jam Mulai</th>
                        <th class="px-4 py-3 font-semibold">Jam Selesai</th>
                        <th class="px-4 py-3 font-semibold">Rentang Waktu</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jams as $jam)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $jam->label }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ substr($jam->jam_mulai, 0, 5) }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ substr($jam->jam_selesai, 0, 5) }}</td>
                            <td class="px-4 py-3">
                                <x-badge type="info">{{ $jam->rentang_waktu }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('master.jam.edit', $jam) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('master.jam.destroy', $jam) }}', '{{ addslashes($jam->label) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Data jam belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $jams->links() }}
        </div>
    </div>
</x-layouts.app>
