<x-layouts.app title="Tambah Ruangan" header="Tambah Ruangan">
    <div class="max-w-xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.ruangan.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Data"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data ruangan ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kode_ruangan" label="Kode Ruangan" placeholder="RNG-06" :required="true" />
                <x-form-input name="nama_ruangan" label="Nama Ruangan" placeholder="Studio Piano A2" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kapasitas" label="Kapasitas (Orang)" type="number" min="1" value="4" :required="true" />
                <x-form-select name="status" label="Status" :required="true">
                    <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="perbaikan" {{ old('status') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </x-form-select>
            </div>

            <x-form-input name="fasilitas" label="Fasilitas" placeholder="AC, Piano, Peredam Suara..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.ruangan.index') }}"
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
