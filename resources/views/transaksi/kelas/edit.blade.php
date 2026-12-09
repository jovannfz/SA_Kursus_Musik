<x-layouts.app title="Ubah Kelas" header="Ubah Kelas Kursus">
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('transaksi.kelas.update', $kelas) }}" class="space-y-5"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Kelas"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data kelas ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="kode_kelas" label="Kode Kelas" :value="$kelas->kode_kelas" :required="true" />
                <x-form-input name="nama_kelas" label="Nama Kelas" :value="$kelas->nama_kelas" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="instruktur_id" label="Instruktur" :required="true">
                    @foreach ($instrukturs as $ins)
                        <option value="{{ $ins->id }}" {{ old('instruktur_id', $kelas->instruktur_id) == $ins->id ? 'selected' : '' }}>
                            {{ $ins->nama }} ({{ $ins->spesialisasi }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="alat_musik_id" label="Alat Musik" :required="true">
                    @foreach ($alatMusiks as $alat)
                        <option value="{{ $alat->id }}" {{ old('alat_musik_id', $kelas->alat_musik_id) == $alat->id ? 'selected' : '' }}>
                            {{ $alat->nama_alat }}
                        </option>
                    @endforeach
                </x-form-select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-select name="hari_id" label="Hari" :required="true">
                    @foreach ($haris as $hari)
                        <option value="{{ $hari->id }}" {{ old('hari_id', $kelas->hari_id) == $hari->id ? 'selected' : '' }}>
                            {{ $hari->nama_hari }}
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="jam_id" label="Jam / Sesi" :required="true">
                    @foreach ($jams as $jam)
                        <option value="{{ $jam->id }}" {{ old('jam_id', $kelas->jam_id) == $jam->id ? 'selected' : '' }}>
                            {{ $jam->label }} ({{ $jam->rentang_waktu }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="ruangan_id" label="Ruangan" :required="true">
                    @foreach ($ruangans as $ruang)
                        <option value="{{ $ruang->id }}" {{ old('ruangan_id', $kelas->ruangan_id) == $ruang->id ? 'selected' : '' }}>
                            {{ $ruang->nama_ruangan }}
                        </option>
                    @endforeach
                </x-form-select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-select name="biaya_id" label="Paket Biaya">
                    <option value="">-- Opsional --</option>
                    @foreach ($biayas as $biaya)
                        <option value="{{ $biaya->id }}" {{ old('biaya_id', $kelas->biaya_id) == $biaya->id ? 'selected' : '' }}>
                            {{ $biaya->nama_biaya }} (Rp {{ number_format($biaya->nominal, 0, ',', '.') }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-input name="tanggal_mulai" label="Tanggal Mulai" type="date" :value="$kelas->tanggal_mulai->format('Y-m-d')" :required="true" />

                <x-form-select name="status" label="Status Kelas" :required="true">
                    <option value="aktif" {{ old('status', $kelas->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ old('status', $kelas->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="nonaktif" {{ old('status', $kelas->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </x-form-select>
            </div>

            @php
                $selectedSiswas = old('siswa_ids', $kelas->siswas->pluck('id')->toArray());
            @endphp
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Pilih Siswa Peserta <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-52 overflow-y-auto p-3.5 rounded-lg border border-slate-300 bg-slate-50">
                    @foreach ($siswas as $siswa)
                        <label class="flex items-center gap-2.5 p-2 rounded-lg bg-white border border-slate-200 hover:border-blue-400 cursor-pointer text-sm">
                            <input type="checkbox"
                                   name="siswa_ids[]"
                                   value="{{ $siswa->id }}"
                                   {{ in_array($siswa->id, $selectedSiswas) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="truncate">
                                <span class="font-medium text-slate-900">{{ $siswa->nama }}</span>
                                <span class="text-xs text-slate-500">({{ $siswa->kode_siswa }})</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('siswa_ids')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <x-form-textarea name="keterangan" label="Keterangan" :value="$kelas->keterangan" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.kelas.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Perbarui Kelas
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
