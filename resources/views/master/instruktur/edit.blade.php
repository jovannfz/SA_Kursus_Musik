<x-layouts.app title="Ubah Instruktur" header="Ubah Instruktur">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.instruktur.update', $instruktur) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Data"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data instruktur ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kode_instruktur" label="Kode Instruktur" :value="$instruktur->kode_instruktur" :required="true" />
                <x-form-input name="nama" label="Nama Lengkap" :value="$instruktur->nama" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="jenis_kelamin" label="Jenis Kelamin" :required="true">
                    <option value="L" {{ old('jenis_kelamin', $instruktur->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $instruktur->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </x-form-select>
                <x-form-input name="spesialisasi" label="Spesialisasi Alat Musik" :value="$instruktur->spesialisasi" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="no_telepon" label="No. Telepon" :value="$instruktur->no_telepon" :required="true" />
                <x-form-input name="email" label="Email" type="email" :value="$instruktur->email" />
            </div>

            <x-form-select name="status" label="Status" :required="true">
                <option value="aktif" {{ old('status', $instruktur->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status', $instruktur->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </x-form-select>

            <x-form-textarea name="alamat" label="Alamat" :value="$instruktur->alamat" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.instruktur.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors cursor-pointer">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
