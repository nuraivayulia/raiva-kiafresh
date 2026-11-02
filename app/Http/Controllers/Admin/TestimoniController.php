<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestimoniController extends Controller
{
    public function index()
    {
        $testimonis = DB::table('testimonis')
            ->leftJoin('pelanggan', 'testimonis.pelanggan_id', '=', 'pelanggan.id')
            ->select('testimonis.*', 'pelanggan.nama as nama_pelanggan')
            ->orderByDesc('testimonis.created_at')
            ->paginate(10);

        return view('admin.testimoni.index', compact('testimonis'));
    }

    public function create()
    {
        $pelanggans = DB::table('pelanggan')->orderBy('nama')->get();

        return view('admin.testimoni.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'ulasan' => ['required', 'string'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        DB::table('testimonis')->insert([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(int $testimoni)
    {
        $testimoni = DB::table('testimonis')
            ->leftJoin('pelanggan', 'testimonis.pelanggan_id', '=', 'pelanggan.id')
            ->select('testimonis.*', 'pelanggan.nama as nama_pelanggan')
            ->where('testimonis.id', $testimoni)
            ->firstOrFail();
        $pelanggans = DB::table('pelanggan')->orderBy('nama')->get();

        return view('admin.testimoni.edit', compact('testimoni', 'pelanggans'));
    }

    public function update(Request $request, int $testimoni)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'ulasan' => ['required', 'string'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        DB::table('testimonis')->where('id', $testimoni)->firstOrFail();

        DB::table('testimonis')
            ->where('id', $testimoni)
            ->update([...$data, 'updated_at' => now()]);

        return redirect()->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(int $testimoni)
    {
        abort_if(DB::table('testimonis')->where('id', $testimoni)->delete() === 0, 404);

        return redirect()->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
