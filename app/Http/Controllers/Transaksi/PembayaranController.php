<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Biaya;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $pembayarans = Pembayaran::with(['siswa', 'kelas'])
            ->when($search, fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('no_invoice', 'like', "%{$search}%")
                    ->orWhere('jenis_pembayaran', 'like', "%{$search}%")
                    ->orWhereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$search}%"));
            }))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('tanggal_bayar')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.pembayaran.index', compact('pembayarans', 'search', 'status'));
    }

    public function create(): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $biayas = Biaya::orderBy('nama_biaya')->get();
        $nextInvoice = 'INV-' . date('Y') . '-' . str_pad((string) (Pembayaran::max('id') + 1), 4, '0', STR_PAD_LEFT);

        return view('transaksi.pembayaran.create', compact('siswas', 'kelasList', 'biayas', 'nextInvoice'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_invoice' => ['required', 'string', 'max:30', 'unique:pembayarans,no_invoice'],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'biaya_id' => ['nullable', 'exists:biayas,id'],
            'jenis_pembayaran' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'integer', 'min:0'],
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'Transfer', 'QRIS'])],
            'status' => ['required', Rule::in(['lunas', 'belum_lunas'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        Pembayaran::create($validated);

        return redirect()->route('transaksi.pembayaran.index')
            ->with('success', 'Transaksi pembayaran berhasil dicatat.');
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load(['siswa', 'kelas', 'biaya']);

        return view('transaksi.pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $biayas = Biaya::orderBy('nama_biaya')->get();

        return view('transaksi.pembayaran.edit', compact('pembayaran', 'siswas', 'kelasList', 'biayas'));
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'no_invoice' => ['required', 'string', 'max:30', Rule::unique('pembayarans', 'no_invoice')->ignore($pembayaran->id)],
            'siswa_id' => ['required', 'exists:siswas,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'biaya_id' => ['nullable', 'exists:biayas,id'],
            'jenis_pembayaran' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'integer', 'min:0'],
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'Transfer', 'QRIS'])],
            'status' => ['required', Rule::in(['lunas', 'belum_lunas'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        $pembayaran->update($validated);

        return redirect()->route('transaksi.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->delete();

        return redirect()->route('transaksi.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
