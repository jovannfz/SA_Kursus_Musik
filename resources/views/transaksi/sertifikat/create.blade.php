<x-layouts.app title="Buat Sertifikat" header="Terbitkan Sertifikat Baru">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('transaksi.sertifikat.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Terbitkan Sertifikat"
              data-confirm-message="Apakah Anda yakin ingin menerbitkan sertifikat ini?"
              data-confirm-button="Ya, Terbitkan">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="nomor_sertifikat" label="Nomor Sertifikat" :value="$nextNomor" :required="true" />
                <x-form-input name="tanggal_terbit" label="Tanggal Terbit" type="date" :value="date('Y-m-d')" :required="true" />
            </div>

            <x-form-select name="siswa_id" label="Pilih Siswa Penerima" :required="true">
                <option value="">-- Pilih Siswa --</option>
                @foreach ($siswas as $s)
                    <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }} ({{ $s->kode_siswa }})
                    </option>
                @endforeach
            </x-form-select>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="kelas_id" label="Kelas (Opsional)">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </x-form-select>

                <x-form-select name="alat_musik_id" label="Alat Musik (Opsional)">
                    <option value="">-- Pilih Alat Musik --</option>
                    @foreach ($alatMusiks as $a)
                        <option value="{{ $a->id }}" {{ old('alat_musik_id') == $a->id ? 'selected' : '' }}>{{ $a->nama_alat }}</option>
                    @endforeach
                </x-form-select>
            </div>

            <x-form-input name="judul_sertifikat" label="Judul Sertifikat" placeholder="Sertifikat Kelulusan Piano Tingkat Dasar" :required="true" />

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-select name="tingkat" label="Tingkat" :required="true">
                    @foreach (['Dasar', 'Menengah', 'Lanjutan', 'Mahir'] as $t)
                        <option value="{{ $t }}" {{ old('tingkat', 'Dasar') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </x-form-select>

                <x-form-select name="predikat" label="Predikat" :required="true">
                    @foreach (['Sangat Baik', 'Baik', 'Cukup', 'Cum Laude'] as $pr)
                        <option value="{{ $pr }}" {{ old('predikat', 'Sangat Baik') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                    @endforeach
                </x-form-select>

                <x-form-input name="penandatangan" label="Penandatangan" value="Pimpinan SA Kursus Musik" :required="true" />
            </div>

            <x-form-textarea name="keterangan" label="Keterangan" placeholder="Catatan tambahan sertifikat..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.sertifikat.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Terbitkan Sertifikat
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
