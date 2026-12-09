<x-layouts.app title="Ubah Pembayaran" header="Ubah Pembayaran Siswa">
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('transaksi.pembayaran.update', $pembayaran) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Pembayaran"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data pembayaran ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="no_invoice" label="No. Faktur" :value="$pembayaran->no_invoice" :required="true" />
                <x-form-input name="tanggal_bayar" label="Tanggal Pembayaran" type="date" :value="$pembayaran->tanggal_bayar->format('Y-m-d')" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="siswa_id" label="Pilih Siswa" :required="true">
                    @foreach ($siswas as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id', $pembayaran->siswa_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kode_siswa }})
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="kelas_id" label="Kelas (Opsional)">
                    <option value="">-- Tidak Terkait Kelas --</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $pembayaran->kelas_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </x-form-select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="jenis_pembayaran" label="Jenis Pembayaran" :value="$pembayaran->jenis_pembayaran" :required="true" />
                <x-form-input name="nominal" label="Nominal (Rp)" type="number" min="0" :value="$pembayaran->nominal" :required="true" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select name="metode_pembayaran" label="Metode Pembayaran" :required="true">
                    @foreach (['Tunai', 'Transfer', 'QRIS'] as $m)
                        <option value="{{ $m }}" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </x-form-select>

                <x-form-select name="status" label="Status Pembayaran" :required="true">
                    <option value="lunas" {{ old('status', $pembayaran->status) === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_lunas" {{ old('status', $pembayaran->status) === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                </x-form-select>
            </div>

            <x-form-textarea name="keterangan" label="Keterangan" :value="$pembayaran->keterangan" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('transaksi.pembayaran.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 cursor-pointer">
                    Perbarui Pembayaran
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
