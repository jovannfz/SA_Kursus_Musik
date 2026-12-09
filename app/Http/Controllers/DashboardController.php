<?php

namespace App\Http\Controllers;

use App\Models\Hari;
use App\Models\Instruktur;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Ruangan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_instruktur' => Instruktur::count(),
            'total_siswa' => Siswa::count(),
            'total_kelas' => Kelas::count(),
            'total_ruangan' => Ruangan::count(),
        ];

        $todayUrutan = Carbon::now()->dayOfWeekIso;
        $hariIni = Hari::where('urutan', $todayUrutan)->first();

        $jadwalHariIni = collect();
        if ($hariIni) {
            $jadwalHariIni = Kelas::with(['jam', 'instruktur', 'ruangan', 'alatMusik'])
                ->where('hari_id', $hariIni->id)
                ->where('status', 'aktif')
                ->get()
                ->sortBy(fn ($k) => $k->jam->jam_mulai ?? '00:00');
        }

        $transaksiTerbaru = Pembayaran::with('siswa')
            ->latest('tanggal_bayar')
            ->latest('id')
            ->take(8)
            ->get();

        return view('dashboard', compact('stats', 'hariIni', 'jadwalHariIni', 'transaksiTerbaru'));
    }
}
