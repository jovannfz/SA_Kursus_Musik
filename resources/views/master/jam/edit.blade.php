<x-layouts.app title="Ubah Jam" header="Ubah Jam">
    <div class="max-w-lg bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
        <form method="POST" action="{{ route('master.jam.update', $jam) }}" class="space-y-4"
              data-confirm
              data-confirm-title="Konfirmasi Perubahan Data"
              data-confirm-message="Apakah Anda yakin ingin memperbarui data jam ini?"
              data-confirm-button="Ya, Perbarui">
            @csrf
            @method('PUT')

            <x-form-input name="label" label="Label Sesi" :value="$jam->label" :required="true" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="jam_mulai" label="Jam Mulai" type="time" :value="substr($jam->jam_mulai, 0, 5)" :required="true" />
                <x-form-input name="jam_selesai" label="Jam Selesai" type="time" :value="substr($jam->jam_selesai, 0, 5)" :required="true" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('master.jam.index') }}"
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
