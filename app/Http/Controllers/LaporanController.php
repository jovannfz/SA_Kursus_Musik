<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use App\Models\Kelas;
use App\Models\LombaMusik;
use App\Models\Pembayaran;
use App\Models\Penilaian;
use App\Models\Sertifikat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private const JENIS_LAPORAN = [
        'instruktur' => 'Laporan Data Instruktur',
        'siswa' => 'Laporan Data Siswa',
        'kelas' => 'Laporan Kelas Kursus',
        'pembayaran' => 'Laporan Pembayaran',
        'penilaian' => 'Laporan Penilaian Siswa',
        'sertifikat' => 'Laporan Penerbitan Sertifikat',
        'lomba' => 'Laporan Lomba Musik',
    ];

    public function index(Request $request): View
    {
        $jenis = $request->input('jenis', 'pembayaran');
        if (! array_key_exists($jenis, self::JENIS_LAPORAN)) {
            $jenis = 'pembayaran';
        }

        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');

        $data = $this->queryLaporan($jenis, $tanggalMulai, $tanggalSelesai, $status);

        return view('laporan.index', [
            'jenisList' => self::JENIS_LAPORAN,
            'jenis' => $jenis,
            'judulLaporan' => self::JENIS_LAPORAN[$jenis],
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'status' => $status,
            'data' => $data,
        ]);
    }

    public function pdf(Request $request): Response
    {
        $jenis = $request->input('jenis', 'pembayaran');
        if (! array_key_exists($jenis, self::JENIS_LAPORAN)) {
            $jenis = 'pembayaran';
        }

        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');

        $data = $this->queryLaporan($jenis, $tanggalMulai, $tanggalSelesai, $status);
        $judulLaporan = self::JENIS_LAPORAN[$jenis];

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'jenis',
            'judulLaporan',
            'tanggalMulai',
            'tanggalSelesai',
            'status',
            'data'
        ))->setPaper('a4', 'landscape');

        return $pdf->stream("laporan-{$jenis}-" . date('Ymd') . '.pdf');
    }

    private function queryLaporan(string $jenis, ?string $tanggalMulai, ?string $tanggalSelesai, ?string $status)
    {
        return match ($jenis) {
            'instruktur' => Instruktur::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderBy('nama')
                ->get(),

            'siswa' => Siswa::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_daftar', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_daftar', '<=', $tanggalSelesai))
                ->orderBy('nama')
                ->get(),

            'kelas' => Kelas::with(['instruktur', 'alatMusik', 'hari', 'jam', 'ruangan', 'siswas'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_mulai', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_mulai', '<=', $tanggalSelesai))
                ->orderBy('kode_kelas')
                ->get(),

            'pembayaran' => Pembayaran::with(['siswa', 'kelas'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_bayar', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $tanggalSelesai))
                ->latest('tanggal_bayar')
                ->get(),

            'penilaian' => Penilaian::with(['kelas', 'siswa', 'instruktur'])
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
                ->latest('tanggal_penilaian')
                ->get(),

            'sertifikat' => Sertifikat::with(['siswa', 'kelas', 'alatMusik'])
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_terbit', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_terbit', '<=', $tanggalSelesai))
                ->latest('tanggal_terbit')
                ->get(),

            'lomba' => LombaMusik::with(['siswa', 'alatMusik'])
                ->when($tanggalMulai, fn ($q) => $q->whereDate('tanggal_lomba', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn ($q) => $q->whereDate('tanggal_lomba', '<=', $tanggalSelesai))
                ->latest('tanggal_lomba')
                ->get(),
        };
    }
}
