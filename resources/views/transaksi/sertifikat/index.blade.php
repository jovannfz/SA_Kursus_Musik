<x-layouts.app title="Pembuatan Sertifikat" header="Transaksi — Pembuatan Sertifikat">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <x-table-toolbar
            :searchRoute="route('transaksi.sertifikat.index')"
            :createRoute="route('transaksi.sertifikat.create')"
            createLabel="Buat Sertifikat"
            :search="$search"
            placeholder="Cari nomor sertifikat, judul, atau siswa..."
        />

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No. Sertifikat</th>
                        <th class="px-4 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-3 font-semibold">Judul Sertifikat</th>
                        <th class="px-4 py-3 font-semibold">Tingkat / Predikat</th>
                        <th class="px-4 py-3 font-semibold">Tgl Terbit</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sertifikats as $cert)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">{{ $cert->nomor_sertifikat }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $cert->siswa->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="text-slate-800">{{ $cert->judul_sertifikat }}</div>
                                <div class="text-xs text-slate-500">{{ $cert->alatMusik->nama_alat ?? ($cert->kelas->nama_kelas ?? '-') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge type="info">{{ $cert->tingkat }}</x-badge>
                                <x-badge type="success">{{ $cert->predikat }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $cert->tanggal_terbit->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('transaksi.sertifikat.pdf', $cert) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100" title="Unduh / Cetak PDF">
                                    <i data-lucide="file-down" class="w-3.5 h-3.5"></i>
                                    <span>PDF</span>
                                </a>
                                <a href="{{ route('transaksi.sertifikat.show', $cert) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('transaksi.sertifikat.edit', $cert) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('transaksi.sertifikat.destroy', $cert) }}', '{{ addslashes($cert->nomor_sertifikat) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada sertifikat yang diterbitkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $sertifikats->links() }}
        </div>
    </div>
</x-layouts.app>
