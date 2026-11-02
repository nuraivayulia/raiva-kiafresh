<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'layanan'])
            ->latest()
            ->paginate(10);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama_layanan')->get();

        return view('admin.pesanan.create', compact('pelanggans', 'layanans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'layanan_id' => ['required', 'exists:layanan,id'],
            'status_pesanan' => ['required', 'string', 'in:Menunggu,Proses,Selesai,Dibatalkan'],
        ]);

        Pesanan::create($data);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama_layanan')->get();

        return view('admin.pesanan.edit', compact('pesanan', 'pelanggans', 'layanans'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'layanan_id' => ['required', 'exists:layanan,id'],
            'status_pesanan' => ['required', 'string', 'in:Menunggu,Proses,Selesai,Dibatalkan'],
        ]);

        $pesanan->update($data);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
