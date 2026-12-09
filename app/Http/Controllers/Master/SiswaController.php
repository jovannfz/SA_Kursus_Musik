<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $siswas = Siswa::query()
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('kode_siswa', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('no_telepon', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('master.siswa.index', compact('siswas', 'search'));
    }

    public function create(): View
    {
        return view('master.siswa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_siswa' => ['required', 'string', 'max:20', 'unique:siswas,kode_siswa'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'tanggal_daftar' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Siswa::create($validated);

        return redirect()->route('master.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load(['kelas.instruktur', 'kelas.alatMusik', 'pembayarans', 'penilaians.kelas', 'sertifikats', 'lombaMusiks']);

        return view('master.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa): View
    {
        return view('master.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $validated = $request->validate([
            'kode_siswa' => ['required', 'string', 'max:20', Rule::unique('siswas', 'kode_siswa')->ignore($siswa->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'tanggal_daftar' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $siswa->update($validated);

        return redirect()->route('master.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('master.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
