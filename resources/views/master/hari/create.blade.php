<x-layouts.app title="Tambah Hari" header="Tambah Hari">
    <div class="max-w-lg bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.hari.store') }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Simpan Data"
              data-confirm-message="Apakah Anda yakin ingin menyimpan data hari ini?"
              data-confirm-button="Ya, Simpan">
            @csrf

            <x-form-input name="nama_hari" label="Nama Hari" placeholder="Senin" :required="true" />
            <x-form-input name="urutan" label="Urutan Hari (1 = Senin, 7 = Minggu)" type="number" min="1" max="7" :required="true" />

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.hari.index') }}"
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
