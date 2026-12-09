<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Biaya;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BiayaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $biayas = Biaya::query()
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('nama_biaya', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.biaya.index', compact('biayas', 'search'));
    }

    public function create(): View
    {
        return view('master.biaya.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_biaya' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(['pendaftaran', 'bulanan', 'ujian', 'lainnya'])],
            'nominal' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Biaya::create($validated);

        return redirect()->route('master.biaya.index')
            ->with('success', 'Data biaya berhasil ditambahkan.');
    }

    public function edit(Biaya $biaya): View
    {
        return view('master.biaya.edit', compact('biaya'));
    }

    public function update(Request $request, Biaya $biaya): RedirectResponse
    {
        $validated = $request->validate([
            'nama_biaya' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(['pendaftaran', 'bulanan', 'ujian', 'lainnya'])],
            'nominal' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $biaya->update($validated);

        return redirect()->route('master.biaya.index')
            ->with('success', 'Data biaya berhasil diperbarui.');
    }

    public function destroy(Biaya $biaya): RedirectResponse
    {
        $biaya->delete();

        return redirect()->route('master.biaya.index')
            ->with('success', 'Data biaya berhasil dihapus.');
    }
}
