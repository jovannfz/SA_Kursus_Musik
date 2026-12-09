<x-layouts.app title="Tambah Alat Musik" header="Tambah Alat Musik">
    <div class="max-w-xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.alat-musik.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Data"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data alat musik ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <x-form-input name="kode_alat" label="Kode Alat" placeholder="ALT-007" :required="true" />
            <x-form-input name="nama_alat" label="Nama Alat Musik" placeholder="Contoh: Piano Klasik" :required="true" />
            <x-form-select name="kategori" label="Kategori" :required="true">
                <option value="">-- Pilih Kategori --</option>
                @foreach (['Tekan', 'Petik', 'Gesek', 'Tiup', 'Perkusi', 'Vokal'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </x-form-select>
            <x-form-textarea name="keterangan" label="Keterangan" placeholder="Deskripsi singkat..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.alat-musik.index') }}"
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
