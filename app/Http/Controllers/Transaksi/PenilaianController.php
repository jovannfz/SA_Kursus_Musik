<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $kelasId = $request->input('kelas_id');
        $search = $request->input('search');

        $kelasList = Kelas::with(['instruktur', 'alatMusik', 'siswas'])->orderBy('nama_kelas')->get();
        $selectedKelas = $kelasId ? $kelasList->firstWhere('id', (int) $kelasId) : null;

        $penilaians = Penilaian::with(['kelas', 'siswa', 'instruktur'])
            ->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))
            ->when($search, fn ($q) => $q->whereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%")))
            ->latest('tanggal_penilaian')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.penilaian.index', compact('kelasList', 'selectedKelas', 'penilaians', 'kelasId', 'search'));
    }

    public function create(Request $request): View
    {
        $kelasList = Kelas::with(['instruktur', 'siswas'])->orderBy('nama_kelas')->get();
        $selectedKelasId = $request->input('kelas_id');

        return view('transaksi.penilaian.create', compact('kelasList', 'selectedKelasId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'tanggal_penilaian' => ['required', 'date'],
            'nilai_teknik' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_teori' => ['required', 'integer', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kelas = Kelas::findOrFail($validated['kelas_id']);
        $nilaiAkhir = round(($validated['nilai_teknik'] + $validated['nilai_teori']) / 2, 2);
        $predikat = $this->hitungPredikat($nilaiAkhir);

        Penilaian::create([
            'kelas_id' => $kelas->id,
            'siswa_id' => $validated['siswa_id'],
            'instruktur_id' => $kelas->instruktur_id,
            'tanggal_penilaian' => $validated['tanggal_penilaian'],
            'nilai_teknik' => $validated['nilai_teknik'],
            'nilai_teori' => $validated['nilai_teori'],
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $predikat,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('transaksi.penilaian.index', ['kelas_id' => $kelas->id])
            ->with('success', 'Penilaian siswa berhasil disimpan.');
    }

    public function edit(Penilaian $penilaian): View
    {
        $penilaian->load(['kelas', 'siswa', 'instruktur']);

        return view('transaksi.penilaian.edit', compact('penilaian'));
    }

    public function update(Request $request, Penilaian $penilaian): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_penilaian' => ['required', 'date'],
            'nilai_teknik' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_teori' => ['required', 'integer', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $nilaiAkhir = round(($validated['nilai_teknik'] + $validated['nilai_teori']) / 2, 2);

        $penilaian->update([
            'tanggal_penilaian' => $validated['tanggal_penilaian'],
            'nilai_teknik' => $validated['nilai_teknik'],
            'nilai_teori' => $validated['nilai_teori'],
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $this->hitungPredikat($nilaiAkhir),
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('transaksi.penilaian.index')
            ->with('success', 'Data penilaian berhasil diperbarui.');
    }

    public function destroy(Penilaian $penilaian): RedirectResponse
    {
        $penilaian->delete();

        return redirect()->route('transaksi.penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus.');
    }

    private function hitungPredikat(float $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 75 => 'B',
            $nilai >= 60 => 'C',
            default => 'D',
        };
    }
}
