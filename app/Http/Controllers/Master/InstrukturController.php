<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstrukturController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $instrukturs = Instruktur::query()
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('kode_instruktur', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('spesialisasi', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.instruktur.index', compact('instrukturs', 'search'));
    }

    public function create(): View
    {
        return view('master.instruktur.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_instruktur' => ['required', 'string', 'max:20', 'unique:instrukturs,kode_instruktur'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Instruktur::create($validated);

        return redirect()->route('master.instruktur.index')
            ->with('success', 'Data instruktur berhasil ditambahkan.');
    }

    public function show(Instruktur $instruktur): View
    {
        $instruktur->load(['kelas.alatMusik', 'kelas.hari', 'kelas.jam', 'kelas.ruangan']);

        return view('master.instruktur.show', compact('instruktur'));
    }

    public function edit(Instruktur $instruktur): View
    {
        return view('master.instruktur.edit', compact('instruktur'));
    }

    public function update(Request $request, Instruktur $instruktur): RedirectResponse
    {
        $validated = $request->validate([
            'kode_instruktur' => ['required', 'string', 'max:20', Rule::unique('instrukturs', 'kode_instruktur')->ignore($instruktur->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $instruktur->update($validated);

        return redirect()->route('master.instruktur.index')
            ->with('success', 'Data instruktur berhasil diperbarui.');
    }

    public function destroy(Instruktur $instruktur): RedirectResponse
    {
        if ($instruktur->kelas()->exists() || $instruktur->penilaians()->exists()) {
            return back()->with('error', 'Instruktur tidak dapat dihapus karena masih terkait dengan data kelas atau penilaian.');
        }

        $instruktur->delete();

        return redirect()->route('master.instruktur.index')
            ->with('success', 'Data instruktur berhasil dihapus.');
    }
}
