<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\AlatMusik;
use App\Models\Biaya;
use App\Models\Hari;
use App\Models\Instruktur;
use App\Models\Jam;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $kelasList = Kelas::with(['instruktur', 'alatMusik', 'hari', 'jam', 'ruangan', 'siswas'])
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('kode_kelas', 'like', "%{$search}%")
                    ->orWhere('nama_kelas', 'like', "%{$search}%")
                    ->orWhereHas('instruktur', fn ($i) => $i->where('nama', 'like', "%{$search}%"));
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.kelas.index', compact('kelasList', 'search'));
    }

    public function create(): View
    {
        return view('transaksi.kelas.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:20', 'unique:kelas,kode_kelas'],
            'nama_kelas' => ['required', 'string', 'max:255'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'alat_musik_id' => ['required', 'exists:alat_musiks,id'],
            'hari_id' => ['required', 'exists:haris,id'],
            'jam_id' => ['required', 'exists:jams,id'],
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'biaya_id' => ['nullable', 'exists:biayas,id'],
            'tanggal_mulai' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'selesai', 'nonaktif'])],
            'keterangan' => ['nullable', 'string'],
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['exists:siswas,id'],
        ], [
            'siswa_ids.required' => 'Pilih minimal 1 siswa peserta kelas.',
            'siswa_ids.min' => 'Pilih minimal 1 siswa peserta kelas.',
        ]);

        $kelas = Kelas::create(collect($validated)->except('siswa_ids')->toArray());
        $kelas->siswas()->sync($validated['siswa_ids']);

        return redirect()->route('transaksi.kelas.index')
            ->with('success', 'Kelas kursus baru berhasil dibuat.');
    }

    public function show(Kelas $kela): View
    {
        $kela->load(['instruktur', 'alatMusik', 'hari', 'jam', 'ruangan', 'biaya', 'siswas', 'penilaians.siswa']);

        return view('transaksi.kelas.show', ['kelas' => $kela]);
    }

    public function edit(Kelas $kela): View
    {
        $kela->load('siswas');

        return view('transaksi.kelas.edit', array_merge(['kelas' => $kela], $this->formOptions()));
    }

    public function update(Request $request, Kelas $kela): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:20', Rule::unique('kelas', 'kode_kelas')->ignore($kela->id)],
            'nama_kelas' => ['required', 'string', 'max:255'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'alat_musik_id' => ['required', 'exists:alat_musiks,id'],
            'hari_id' => ['required', 'exists:haris,id'],
            'jam_id' => ['required', 'exists:jams,id'],
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'biaya_id' => ['nullable', 'exists:biayas,id'],
            'tanggal_mulai' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'selesai', 'nonaktif'])],
            'keterangan' => ['nullable', 'string'],
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['exists:siswas,id'],
        ], [
            'siswa_ids.required' => 'Pilih minimal 1 siswa peserta kelas.',
        ]);

        $kela->update(collect($validated)->except('siswa_ids')->toArray());
        $kela->siswas()->sync($validated['siswa_ids']);

        return redirect()->route('transaksi.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela): RedirectResponse
    {
        $kela->delete();

        return redirect()->route('transaksi.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }

    private function formOptions(): array
    {
        return [
            'instrukturs' => Instruktur::where('status', 'aktif')->orderBy('nama')->get(),
            'alatMusiks' => AlatMusik::orderBy('nama_alat')->get(),
            'haris' => Hari::orderBy('urutan')->get(),
            'jams' => Jam::orderBy('jam_mulai')->get(),
            'ruangans' => Ruangan::where('status', 'tersedia')->orderBy('nama_ruangan')->get(),
            'biayas' => Biaya::orderBy('nama_biaya')->get(),
            'siswas' => Siswa::where('status', 'aktif')->orderBy('nama')->get(),
        ];
    }
}
