<x-layouts.app title="Pembayaran" header="Transaksi — Pembayaran">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <form method="GET" action="{{ route('transaksi.pembayaran.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari invoice, siswa, atau jenis..."
                       class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <select name="status"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">-- Semua Status --</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_lunas" {{ $status === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium text-slate-700 cursor-pointer">
                    Cari
                </button>
            </form>

            <a href="{{ route('transaksi.pembayaran.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition-colors shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Catat Pembayaran</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-y border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No. Faktur</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Siswa</th>
                        <th class="px-4 py-3 font-semibold">Jenis Pembayaran</th>
                        <th class="px-4 py-3 font-semibold">Metode</th>
                        <th class="px-4 py-3 font-semibold text-right">Nominal</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pembayarans as $p)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">{{ $p->no_invoice }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $p->siswa->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                <div>{{ $p->jenis_pembayaran }}</div>
                                @if ($p->kelas)
                                    <div class="text-xs text-slate-500">{{ $p->kelas->nama_kelas }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $p->metode_pembayaran }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($p->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :type="$p->status === 'lunas' ? 'success' : 'warning'">
                                    {{ $p->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('transaksi.pembayaran.show', $p) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('transaksi.pembayaran.edit', $p) }}"
                                   class="inline-flex items-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Ubah">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <button type="button"
                                        @click="openDeleteModal('{{ route('transaksi.pembayaran.destroy', $p) }}', '{{ addslashes($p->no_invoice) }}')"
                                        class="inline-flex items-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pembayarans->links() }}
        </div>
    </div>
</x-layouts.app>
