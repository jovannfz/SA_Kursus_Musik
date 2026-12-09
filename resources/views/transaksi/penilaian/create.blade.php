<x-layouts.app title="Input Penilaian" header="Input Penilaian Siswa">
    @php
        $kelasSiswaMap = $kelasList->mapWithKeys(fn ($k) => [
            $k->id => $k->siswas->map(fn ($s) => ['id' => $s->id, 'nama' => $s->nama, 'kode' => $s->kode_siswa])->values()
        ]);
    @endphp

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6"
         x-data="{
             kelasMap: {{ Js::from($kelasSiswaMap) }},
             selectedKelas: '{{ old('kelas_id', $selectedKelasId ?? '') }}',
             selectedSiswa: '{{ old('siswa_id', request('siswa_id', '')) }}',
             get siswaList() {
                 return this.kelasMap[this.selectedKelas] || [];
             }
         }">
        <form method="POST" action="{{ route('transaksi.penilaian.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Penilaian"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data penilaian ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <div>
                <label for="kelas_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Pilih Kelas <span class="text-red-500">*</span>
                </label>
                <select name="kelas_id"
                        id="kelas_id"
                        x-model="selectedKelas"
                        @change="selectedSiswa = ''"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->instruktur->nama ?? '-' }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="siswa_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="siswa_id"
                        id="siswa_id"
                        x-model="selectedSiswa"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Pilih Siswa --</option>
                    <template x-for="s in siswaList" :key="s.id">
                        <option :value="s.id" x-text="s.nama + ' (' + s.kode + ')'" :selected="String(s.id) === String(selectedSiswa)"></option>
                    </template>
                </select>
            </div>

            <x-form-input name="tanggal_penilaian" label="Tanggal Penilaian" type="date" :value="date('Y-m-d')" :required="true" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="nilai_teknik" label="Nilai Teknik (0-100)" type="number" min="0" max="100" placeholder="85" :required="true" />
                <x-form-input name="nilai_teori" label="Nilai Teori (0-100)" type="number" min="0" max="100" placeholder="88" :required="true" />
            </div>

            <x-form-textarea name="keterangan" label="Keterangan / Catatan Penilaian" placeholder="Catatan perkembangan siswa..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.penilaian.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Simpan Penilaian
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
