<x-layouts.app title="Ubah Siswa" header="Ubah Siswa">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.siswa.update', $siswa) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Data"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data siswa ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kode_siswa" label="Kode Siswa" :value="$siswa->kode_siswa" :required="true" />
                <x-form-input name="nama" label="Nama Lengkap" :value="$siswa->nama" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="jenis_kelamin" label="Jenis Kelamin" :required="true">
                    <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </x-form-select>
                <x-form-input name="tanggal_lahir" label="Tanggal Lahir" type="date" :value="$siswa->tanggal_lahir?->format('Y-m-d')" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="no_telepon" label="No. Telepon" :value="$siswa->no_telepon" :required="true" />
                <x-form-input name="email" label="Email" type="email" :value="$siswa->email" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="nama_wali" label="Nama Wali / Orang Tua" :value="$siswa->nama_wali" />
                <x-form-input name="tanggal_daftar" label="Tanggal Daftar" type="date" :value="$siswa->tanggal_daftar->format('Y-m-d')" :required="true" />
            </div>

            <x-form-select name="status" label="Status" :required="true">
                <option value="aktif" {{ old('status', $siswa->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status', $siswa->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </x-form-select>

            <x-form-textarea name="alamat" label="Alamat" :value="$siswa->alamat" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.siswa.index') }}"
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
