<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Hari;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HariController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $haris = Hari::query()
            ->when($search, fn ($q) => $q->where('nama_hari', 'like', "%{$search}%"))
            ->orderBy('urutan')
            ->paginate(10)
            ->withQueryString();

        return view('master.hari.index', compact('haris', 'search'));
    }

    public function create(): View
    {
        return view('master.hari.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_hari' => ['required', 'string', 'max:20', 'unique:haris,nama_hari'],
            'urutan' => ['required', 'integer', 'min:1', 'max:7'],
        ]);

        Hari::create($validated);

        return redirect()->route('master.hari.index')
            ->with('success', 'Data hari berhasil ditambahkan.');
    }

    public function edit(Hari $hari): View
    {
        return view('master.hari.edit', compact('hari'));
    }

    public function update(Request $request, Hari $hari): RedirectResponse
    {
        $validated = $request->validate([
            'nama_hari' => ['required', 'string', 'max:20', Rule::unique('haris', 'nama_hari')->ignore($hari->id)],
            'urutan' => ['required', 'integer', 'min:1', 'max:7'],
        ]);

        $hari->update($validated);

        return redirect()->route('master.hari.index')
            ->with('success', 'Data hari berhasil diperbarui.');
    }

    public function destroy(Hari $hari): RedirectResponse
    {
        if ($hari->kelas()->exists()) {
            return back()->with('error', 'Data hari tidak dapat dihapus karena masih digunakan pada jadwal kelas.');
        }

        $hari->delete();

        return redirect()->route('master.hari.index')
            ->with('success', 'Data hari berhasil dihapus.');
    }
}
