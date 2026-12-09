<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\AlatMusik;
use App\Models\LombaMusik;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LombaMusikController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $lombas = LombaMusik::with(['siswa', 'alatMusik'])
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('nama_lomba', 'like', "%{$search}%")
                    ->orWhere('prestasi', 'like', "%{$search}%")
                    ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%"));
            }))
            ->latest('tanggal_lomba')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.lomba.index', compact('lombas', 'search'));
    }

    public function create(): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $alatMusiks = AlatMusik::orderBy('nama_alat')->get();

        return view('transaksi.lomba.create', compact('siswas', 'alatMusiks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lomba' => ['required', 'string', 'max:255'],
            'tanggal_lomba' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'alat_musik_id' => ['nullable', 'exists:alat_musiks,id'],
            'prestasi' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        LombaMusik::create($validated);

        return redirect()->route('transaksi.lomba.index')
            ->with('success', 'Data lomba musik berhasil ditambahkan.');
    }

    public function edit(LombaMusik $lomba): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $alatMusiks = AlatMusik::orderBy('nama_alat')->get();

        return view('transaksi.lomba.edit', compact('lomba', 'siswas', 'alatMusiks'));
    }

    public function update(Request $request, LombaMusik $lomba): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lomba' => ['required', 'string', 'max:255'],
            'tanggal_lomba' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'alat_musik_id' => ['nullable', 'exists:alat_musiks,id'],
            'prestasi' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $lomba->update($validated);

        return redirect()->route('transaksi.lomba.index')
            ->with('success', 'Data lomba musik berhasil diperbarui.');
    }

    public function destroy(LombaMusik $lomba): RedirectResponse
    {
        $lomba->delete();

        return redirect()->route('transaksi.lomba.index')
            ->with('success', 'Data lomba musik berhasil dihapus.');
    }
}
