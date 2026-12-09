<x-layouts.app title="Detail Pembayaran" header="Detail Kwitansi Pembayaran">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-200">
            <div>
                <span class="text-xs font-medium text-blue-600">{{ $pembayaran->no_invoice }}</span>
                <h2 class="text-xl font-bold text-slate-900">Bukti Pembayaran Kursus</h2>
            </div>
            <x-badge :type="$pembayaran->status === 'lunas' ? 'success' : 'warning'">
                {{ $pembayaran->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
            </x-badge>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Nama Siswa</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $pembayaran->siswa->nama ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Tanggal Pembayaran</dt>
                <dd class="font-medium text-slate-900 mt-0.5">{{ $pembayaran->tanggal_bayar->format('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Jenis Pembayaran</dt>
                <dd class="font-medium text-slate-900 mt-0.5">{{ $pembayaran->jenis_pembayaran }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Metode Pembayaran</dt>
                <dd class="font-medium text-slate-900 mt-0.5">{{ $pembayaran->metode_pembayaran }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Kelas Terkait</dt>
                <dd class="font-medium text-slate-900 mt-0.5">{{ $pembayaran->kelas->nama_kelas ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Total Nominal</dt>
                <dd class="text-lg font-bold text-blue-600 mt-0.5">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</dd>
            </div>
            @if ($pembayaran->keterangan)
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Keterangan</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $pembayaran->keterangan }}</dd>
                </div>
            @endif
        </dl>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 print:hidden">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('transaksi.pembayaran.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                Kembali
            </a>
        </div>
    </div>
</x-layouts.app>
