<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Jam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JamController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $jams = Jam::query()
            ->when($search, fn ($q) => $q->where('label', 'like', "%{$search}%"))
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('master.jam.index', compact('jams', 'search'));
    }

    public function create(): View
    {
        return view('master.jam.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        Jam::create($validated);

        return redirect()->route('master.jam.index')
            ->with('success', 'Data jam berhasil ditambahkan.');
    }

    public function edit(Jam $jam): View
    {
        return view('master.jam.edit', compact('jam'));
    }

    public function update(Request $request, Jam $jam): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $jam->update($validated);

        return redirect()->route('master.jam.index')
            ->with('success', 'Data jam berhasil diperbarui.');
    }

    public function destroy(Jam $jam): RedirectResponse
    {
        if ($jam->kelas()->exists()) {
            return back()->with('error', 'Data jam tidak dapat dihapus karena masih digunakan pada jadwal kelas.');
        }

        $jam->delete();

        return redirect()->route('master.jam.index')
            ->with('success', 'Data jam berhasil dihapus.');
    }
}
