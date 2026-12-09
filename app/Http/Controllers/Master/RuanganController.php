<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $ruangans = Ruangan::query()
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('kode_ruangan', 'like', "%{$search}%")
                    ->orWhere('nama_ruangan', 'like', "%{$search}%")
                    ->orWhere('fasilitas', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.ruangan.index', compact('ruangans', 'search'));
    }

    public function create(): View
    {
        return view('master.ruangan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_ruangan' => ['required', 'string', 'max:20', 'unique:ruangans,kode_ruangan'],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['tersedia', 'perbaikan'])],
        ]);

        Ruangan::create($validated);

        return redirect()->route('master.ruangan.index')
            ->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan): View
    {
        return view('master.ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'kode_ruangan' => ['required', 'string', 'max:20', Rule::unique('ruangans', 'kode_ruangan')->ignore($ruangan->id)],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['tersedia', 'perbaikan'])],
        ]);

        $ruangan->update($validated);

        return redirect()->route('master.ruangan.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        if ($ruangan->kelas()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih digunakan pada jadwal kelas.');
        }

        $ruangan->delete();

        return redirect()->route('master.ruangan.index')
            ->with('success', 'Data ruangan berhasil dihapus.');
    }
}
