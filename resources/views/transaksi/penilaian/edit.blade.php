<x-layouts.app title="Ubah Penilaian" header="Ubah Penilaian Siswa">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6 space-y-4">
        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            <p class="font-semibold text-slate-900">{{ $penilaian->siswa->nama ?? '-' }}</p>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelas: {{ $penilaian->kelas->nama_kelas ?? '-' }} • Instruktur: {{ $penilaian->instruktur->nama ?? '-' }}
            </p>
        </div>

        <form method="POST" action="{{ route('transaksi.penilaian.update', $penilaian) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Penilaian"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data penilaian ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <x-form-input name="tanggal_penilaian" label="Tanggal Penilaian" type="date" :value="$penilaian->tanggal_penilaian->format('Y-m-d')" :required="true" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="nilai_teknik" label="Nilai Teknik (0-100)" type="number" min="0" max="100" :value="$penilaian->nilai_teknik" :required="true" />
                <x-form-input name="nilai_teori" label="Nilai Teori (0-100)" type="number" min="0" max="100" :value="$penilaian->nilai_teori" :required="true" />
            </div>

            <x-form-textarea name="keterangan" label="Keterangan / Catatan Penilaian" :value="$penilaian->keterangan" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.penilaian.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Perbarui Penilaian
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
