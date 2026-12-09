<x-layouts.app title="Catat Pembayaran" header="Catat Pembayaran Siswa">
    @php
        $biayaMap = $biayas->mapWithKeys(fn ($b) => [$b->id => ['nama' => $b->nama_biaya, 'nominal' => $b->nominal]]);
    @endphp

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6"
         x-data="{
             biayas: {{ Js::from($biayaMap) }},
             jenis: '{{ old('jenis_pembayaran', '') }}',
             nominal: '{{ old('nominal', '') }}',
             pilihBiaya(id) {
                 if (id && this.biayas[id]) {
                     this.jenis = this.biayas[id].nama;
                     this.nominal = this.biayas[id].nominal;
                 }
             }
         }">
        <form method="POST" action="{{ route('transaksi.pembayaran.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Pembayaran"
              data-confirm-message="Apakah Anda yakin data pembayaran sudah benar dan ingin disimpan?"
              data-confirm-button="Ya, Simpan Pembayaran">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="no_invoice" label="No. Faktur" :value="$nextInvoice" :required="true" />
                <x-form-input name="tanggal_bayar" label="Tanggal Pembayaran" type="date" :value="date('Y-m-d')" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="siswa_id" label="Pilih Siswa" :required="true">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswas as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kode_siswa }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="kelas_id" label="Kelas (Opsional)">
                    <option value="">-- Tidak Terkait Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </x-form-select>
            </div>

            <div>
                <label for="biaya_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Pilih Master Biaya (Otomatis Isi Jenis & Nominal)
                </label>
                <select name="biaya_id"
                        id="biaya_id"
                        @change="pilihBiaya($event.target.value)"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Input Manual / Pilih Master Biaya --</option>
                    @foreach ($biayas as $b)
                        <option value="{{ $b->id }}" {{ old('biaya_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_biaya }} — Rp {{ number_format($b->nominal, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jenis_pembayaran" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Jenis Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="jenis_pembayaran"
                           id="jenis_pembayaran"
                           x-model="jenis"
                           placeholder="SPP Bulanan / Pendaftaran..."
                           required
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <label for="nominal" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Nominal Pembayaran (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="nominal"
                           id="nominal"
                           x-model="nominal"
                           min="0"
                           placeholder="450000"
                           required
                           class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="metode_pembayaran" label="Metode Pembayaran" :required="true">
                    @foreach (['Tunai', 'Transfer', 'QRIS'] as $m)
                        <option value="{{ $m }}" {{ old('metode_pembayaran', 'Tunai') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </x-form-select>

                <x-form-select name="status" label="Status Pembayaran" :required="true">
                    <option value="lunas" {{ old('status', 'lunas') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_lunas" {{ old('status') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                </x-form-select>
            </div>

            <x-form-textarea name="keterangan" label="Keterangan" placeholder="Catatan pembayaran..." />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.pembayaran.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
