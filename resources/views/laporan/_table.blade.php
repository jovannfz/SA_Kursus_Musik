@if ($jenis === 'instruktur')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">L/P</th>
                <th class="px-4 py-3">Spesialisasi</th>
                <th class="px-4 py-3">No. Telepon</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->kode_instruktur }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->nama }}</td>
                    <td class="px-4 py-3">{{ $row->jenis_kelamin }}</td>
                    <td class="px-4 py-3">{{ $row->spesialisasi }}</td>
                    <td class="px-4 py-3">{{ $row->no_telepon }}</td>
                    <td class="px-4 py-3">{{ ucfirst($row->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@elseif ($jenis === 'siswa')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Siswa</th>
                <th class="px-4 py-3">L/P</th>
                <th class="px-4 py-3">No. Telepon</th>
                <th class="px-4 py-3">Wali</th>
                <th class="px-4 py-3">Tgl Daftar</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->kode_siswa }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->nama }}</td>
                    <td class="px-4 py-3">{{ $row->jenis_kelamin }}</td>
                    <td class="px-4 py-3">{{ $row->no_telepon }}</td>
                    <td class="px-4 py-3">{{ $row->nama_wali ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->tanggal_daftar->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ ucfirst($row->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@elseif ($jenis === 'kelas')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Kelas</th>
                <th class="px-4 py-3">Instruktur</th>
                <th class="px-4 py-3">Alat Musik</th>
                <th class="px-4 py-3">Jadwal & Ruang</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->kode_kelas }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->nama_kelas }}</td>
                    <td class="px-4 py-3">{{ $row->instruktur->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->alatMusik->nama_alat ?? '-' }}</td>
                    <td class="px-4 py-3">{{ ($row->hari->nama_hari ?? '-') . ', ' . ($row->jam->rentang_waktu ?? '-') }} ({{ $row->ruangan->nama_ruangan ?? '-' }})</td>
                    <td class="px-4 py-3">{{ $row->siswas->count() }}</td>
                    <td class="px-4 py-3">{{ ucfirst($row->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@elseif ($jenis === 'pembayaran')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Faktur</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Jenis Pembayaran</th>
                <th class="px-4 py-3">Metode</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Nominal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->no_invoice }}</td>
                    <td class="px-4 py-3">{{ $row->tanggal_bayar->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->siswa->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->jenis_pembayaran }}</td>
                    <td class="px-4 py-3">{{ $row->metode_pembayaran }}</td>
                    <td class="px-4 py-3">{{ $row->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}</td>
                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        @if ($data->count() > 0)
            <tfoot class="bg-slate-50 border-t border-slate-200 font-bold">
                <tr>
                    <td colspan="6" class="px-4 py-3 text-right">Total Pembayaran</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($data->sum('nominal'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@elseif ($jenis === 'penilaian')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Kelas</th>
                <th class="px-4 py-3">Teknik</th>
                <th class="px-4 py-3">Teori</th>
                <th class="px-4 py-3">Akhir</th>
                <th class="px-4 py-3">Predikat</th>
                <th class="px-4 py-3">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->tanggal_penilaian->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->siswa->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->kelas->nama_kelas ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->nilai_teknik }}</td>
                    <td class="px-4 py-3">{{ $row->nilai_teori }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $row->nilai_akhir }}</td>
                    <td class="px-4 py-3">{{ $row->predikat }}</td>
                    <td class="px-4 py-3">{{ $row->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@elseif ($jenis === 'sertifikat')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Sertifikat</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Judul Sertifikat</th>
                <th class="px-4 py-3">Tingkat</th>
                <th class="px-4 py-3">Predikat</th>
                <th class="px-4 py-3">Tgl Terbit</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->nomor_sertifikat }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->siswa->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->judul_sertifikat }}</td>
                    <td class="px-4 py-3">{{ $row->tingkat }}</td>
                    <td class="px-4 py-3">{{ $row->predikat }}</td>
                    <td class="px-4 py-3">{{ $row->tanggal_terbit->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@elseif ($jenis === 'lomba')
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Nama Lomba</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Alat Musik</th>
                <th class="px-4 py-3">Lokasi</th>
                <th class="px-4 py-3">Prestasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($data as $row)
                <tr>
                    <td class="px-4 py-3">{{ $row->tanggal_lomba->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 font-medium">{{ $row->nama_lomba }}</td>
                    <td class="px-4 py-3">{{ $row->siswa->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->alatMusik->nama_alat ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row->lokasi ?? '-' }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $row->prestasi }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@endif
