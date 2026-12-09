<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\AlatMusik;
use App\Models\Kelas;
use App\Models\Sertifikat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $sertifikats = Sertifikat::with(['siswa', 'kelas', 'alatMusik'])
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('nomor_sertifikat', 'like', "%{$search}%")
                    ->orWhere('judul_sertifikat', 'like', "%{$search}%")
                    ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%"));
            }))
            ->latest('tanggal_terbit')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.sertifikat.index', compact('sertifikats', 'search'));
    }

    public function create(): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $alatMusiks = AlatMusik::orderBy('nama_alat')->get();
        $nextNomor = 'CERT/SA/' . date('Y') . '/' . str_pad((string) (Sertifikat::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return view('transaksi.sertifikat.create', compact('siswas', 'kelasList', 'alatMusiks', 'nextNomor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_sertifikat' => ['required', 'string', 'max:50', 'unique:sertifikats,nomor_sertifikat'],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'alat_musik_id' => ['nullable', 'exists:alat_musiks,id'],
            'judul_sertifikat' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:50'],
            'predikat' => ['required', 'string', 'max:50'],
            'tanggal_terbit' => ['required', 'date'],
            'penandatangan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Sertifikat::create($validated);

        return redirect()->route('transaksi.sertifikat.index')
            ->with('success', 'Sertifikat siswa berhasil diterbitkan.');
    }

    public function show(Sertifikat $sertifikat): View
    {
        $sertifikat->load(['siswa', 'kelas', 'alatMusik']);

        return view('transaksi.sertifikat.show', compact('sertifikat'));
    }

    public function edit(Sertifikat $sertifikat): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $alatMusiks = AlatMusik::orderBy('nama_alat')->get();

        return view('transaksi.sertifikat.edit', compact('sertifikat', 'siswas', 'kelasList', 'alatMusiks'));
    }

    public function update(Request $request, Sertifikat $sertifikat): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_sertifikat' => ['required', 'string', 'max:50', Rule::unique('sertifikats', 'nomor_sertifikat')->ignore($sertifikat->id)],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'alat_musik_id' => ['nullable', 'exists:alat_musiks,id'],
            'judul_sertifikat' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'string', 'max:50'],
            'predikat' => ['required', 'string', 'max:50'],
            'tanggal_terbit' => ['required', 'date'],
            'penandatangan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $sertifikat->update($validated);

        return redirect()->route('transaksi.sertifikat.index')
            ->with('success', 'Data sertifikat berhasil diperbarui.');
    }

    public function destroy(Sertifikat $sertifikat): RedirectResponse
    {
        $sertifikat->delete();

        return redirect()->route('transaksi.sertifikat.index')
            ->with('success', 'Data sertifikat berhasil dihapus.');
    }

    public function pdf(Sertifikat $sertifikat): Response
    {
        $sertifikat->load(['siswa', 'kelas', 'alatMusik']);

        $pdf = Pdf::loadView('transaksi.sertifikat.pdf', compact('sertifikat'))
            ->setPaper('a4', 'landscape');

        $filename = 'Sertifikat-' . str_replace(['/', '\\'], '-', $sertifikat->nomor_sertifikat) . '.pdf';

        return $pdf->stream($filename);
    }
}
