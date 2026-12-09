<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\AlatMusik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatMusikController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $alatMusiks = AlatMusik::query()
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('kode_alat', 'like', "%{$search}%")
                    ->orWhere('nama_alat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.alat-musik.index', compact('alatMusiks', 'search'));
    }

    public function create(): View
    {
        return view('master.alat-musik.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:20', 'unique:alat_musiks,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        AlatMusik::create($validated);

        return redirect()->route('master.alat-musik.index')
            ->with('success', 'Data alat musik berhasil ditambahkan.');
    }

    public function edit(AlatMusik $alatMusik): View
    {
        return view('master.alat-musik.edit', compact('alatMusik'));
    }

    public function update(Request $request, AlatMusik $alatMusik): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat' => ['required', 'string', 'max:20', Rule::unique('alat_musiks', 'kode_alat')->ignore($alatMusik->id)],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $alatMusik->update($validated);

        return redirect()->route('master.alat-musik.index')
            ->with('success', 'Data alat musik berhasil diperbarui.');
    }

    public function destroy(AlatMusik $alatMusik): RedirectResponse
    {
        if ($alatMusik->kelas()->exists()) {
            return back()->with('error', 'Alat musik tidak dapat dihapus karena masih digunakan pada data kelas.');
        }

        $alatMusik->delete();

        return redirect()->route('master.alat-musik.index')
            ->with('success', 'Data alat musik berhasil dihapus.');
    }
}
