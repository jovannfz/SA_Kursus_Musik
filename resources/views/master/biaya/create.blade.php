<x-layouts.app title="Tambah Biaya" header="Tambah Biaya">
    <div class="max-w-xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.biaya.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Data"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data biaya ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <x-form-input name="nama_biaya" label="Nama Biaya" placeholder="SPP Bulanan Kelas Reguler" :required="true" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="kategori" label="Kategori" :required="true">
                    @foreach (['pendaftaran' => 'Pendaftaran', 'bulanan' => 'Bulanan', 'ujian' => 'Ujian', 'lainnya' => 'Lainnya'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('kategori', 'bulanan') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </x-form-select>
                <x-form-input name="nominal" label="Nominal (Rp)" type="number" min="0" placeholder="450000" :required="true" />
            </div>
            <x-form-textarea name="keterangan" label="Keterangan" placeholder="Keterangan biaya..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.biaya.index') }}"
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
