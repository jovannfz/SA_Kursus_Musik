<x-layouts.app title="Detail Siswa" header="Detail Siswa">
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs font-medium text-blue-600">{{ $siswa->kode_siswa }}</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $siswa->nama }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge :type="$siswa->status === 'aktif' ? 'success' : 'default'">
                        {{ ucfirst($siswa->status) }}
                    </x-badge>
                    <a href="{{ route('master.siswa.edit', $siswa) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-600 text-white hover:bg-blue-700">
                        Edit
                    </a>
                    <a href="{{ route('master.siswa.index') }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200">
                        Kembali
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Jenis Kelamin</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Lahir</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Daftar</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->tanggal_daftar->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">No. Telepon</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->no_telepon }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Nama Wali</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->nama_wali ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-3">
                    <dt class="text-xs text-slate-500">Alamat</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $siswa->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Kelas Diikuti -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 font-semibold text-sm text-slate-900">
                    Kelas yang Diikuti
                </div>
                <div class="divide-y divide-slate-100 text-sm">
                    @forelse ($siswa->kelas as $k)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-slate-900">{{ $k->nama_kelas }}</p>
                                <p class="text-xs text-slate-500">{{ $k->alatMusik->nama_alat ?? '-' }} • {{ $k->instruktur->nama ?? '-' }}</p>
                            </div>
                            <a href="{{ route('transaksi.kelas.show', $k) }}" class="text-xs text-blue-600 hover:underline">Detail</a>
                        </div>
                    @empty
                        <p class="px-5 py-6 text-center text-slate-500 text-xs">Belum terdaftar di kelas mana pun.</p>
                    @endforelse
                </div>
            </div>

            <!-- Riwayat Pembayaran -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 font-semibold text-sm text-slate-900">
                    Riwayat Pembayaran
                </div>
                <div class="divide-y divide-slate-100 text-sm">
                    @forelse ($siswa->pembayarans as $p)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-slate-900">{{ $p->jenis_pembayaran }}</p>
                                <p class="text-xs text-slate-500">{{ $p->tanggal_bayar->format('d/m/Y') }} • {{ $p->no_invoice }}</p>
                            </div>
                            <span class="font-semibold text-slate-900">Rp {{ number_format($p->nominal, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="px-5 py-6 text-center text-slate-500 text-xs">Belum ada riwayat pembayaran.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
