<x-layouts.app title="Detail Sertifikat" header="Detail Sertifikat">
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-6">
        <div class="border-4 border-double border-[#0B1D3A] rounded-xl p-8 text-center space-y-4 bg-slate-50/40">
            <p class="text-xs uppercase tracking-[0.25em] text-blue-700 font-semibold">SA Kursus Musik</p>
            <h2 class="text-2xl font-bold text-slate-900">SERTIFIKAT KELULUSAN</h2>
            <p class="text-xs text-slate-500">Nomor: {{ $sertifikat->nomor_sertifikat }}</p>

            <p class="text-sm text-slate-600 pt-2">Diberikan kepada:</p>
            <p class="text-2xl font-bold text-[#0B1D3A]">{{ $sertifikat->siswa->nama ?? '-' }}</p>

            <p class="text-sm text-slate-700 max-w-xl mx-auto">
                Atas keberhasilannya menyelesaikan program <strong>{{ $sertifikat->judul_sertifikat }}</strong>
                @if ($sertifikat->alatMusik)
                    pada instrumen <strong>{{ $sertifikat->alatMusik->nama_alat }}</strong>
                @endif
                tingkat <strong>{{ $sertifikat->tingkat }}</strong> dengan predikat <strong>{{ $sertifikat->predikat }}</strong>.
            </p>

            @if ($sertifikat->keterangan)
                <p class="text-xs text-slate-500 italic">{{ $sertifikat->keterangan }}</p>
            @endif

            <div class="pt-6 flex justify-between items-end max-w-md mx-auto text-xs text-slate-600">
                <div class="text-left">
                    <p>Tanggal Terbit</p>
                    <p class="font-semibold text-slate-900 mt-1">{{ $sertifikat->tanggal_terbit->format('d F Y') }}</p>
                </div>
                <div class="text-right">
                    <p>Mengetahui,</p>
                    <p class="font-semibold text-slate-900 mt-6 underline">{{ $sertifikat->penandatangan }}</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('transaksi.sertifikat.pdf', $sertifikat) }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700">
                <i data-lucide="file-down" class="w-4 h-4"></i>
                <span>Cetak / Unduh PDF</span>
            </a>
            <a href="{{ route('transaksi.sertifikat.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                Kembali
            </a>
        </div>
    </div>
</x-layouts.app>
