<x-layouts.app title="Ubah Ruangan" header="Ubah Ruangan">
    <div class="max-w-xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.ruangan.update', $ruangan) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Data"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data ruangan ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kode_ruangan" label="Kode Ruangan" :value="$ruangan->kode_ruangan" :required="true" />
                <x-form-input name="nama_ruangan" label="Nama Ruangan" :value="$ruangan->nama_ruangan" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kapasitas" label="Kapasitas (Orang)" type="number" min="1" :value="$ruangan->kapasitas" :required="true" />
                <x-form-select name="status" label="Status" :required="true">
                    <option value="tersedia" {{ old('status', $ruangan->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="perbaikan" {{ old('status', $ruangan->status) === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </x-form-select>
            </div>

            <x-form-input name="fasilitas" label="Fasilitas" :value="$ruangan->fasilitas" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.ruangan.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
