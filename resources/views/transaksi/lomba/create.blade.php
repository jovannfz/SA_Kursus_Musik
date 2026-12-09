<x-layouts.app title="Tambah Lomba Musik" header="Tambah Data Lomba Musik">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('transaksi.lomba.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Lomba"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data lomba musik ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <x-form-input name="nama_lomba" label="Nama Lomba" placeholder="Festival Musik Pelajar 2026" :required="true" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="tanggal_lomba" label="Tanggal Lomba" type="date" :value="date('Y-m-d')" :required="true" />
                <x-form-input name="lokasi" label="Lokasi Lomba" placeholder="Gedung Kesenian Bandung" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="siswa_id" label="Pilih Siswa Peserta" :required="true">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswas as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kode_siswa }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="alat_musik_id" label="Alat Musik">
                    <option value="">-- Opsional --</option>
                    @foreach ($alatMusiks as $a)
                        <option value="{{ $a->id }}" {{ old('alat_musik_id') == $a->id ? 'selected' : '' }}>{{ $a->nama_alat }}</option>
                    @endforeach
                </x-form-select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kategori" label="Kategori Lomba" placeholder="Solo Piano / Fingerstyle..." />
                <x-form-input name="prestasi" label="Hasil / Prestasi" placeholder="Juara 1 / Finalis / Peserta" :required="true" />
            </div>

            <x-form-textarea name="keterangan" label="Keterangan" placeholder="Catatan prestasi atau repertoar yang dibawakan..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.lomba.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
