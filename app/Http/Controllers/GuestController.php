<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Testimoni;

class GuestController extends Controller
{
    public function home()
    {
        $testimonis = Testimoni::with('pelanggan')->latest()->take(3)->get();
        $pesanans = Pesanan::with('layanan')->latest()->take(5)->get();

        return view('guest.home', compact('testimonis', 'pesanans'));
    }

    public function login()
    {
        return view('guest.login');
    }

    public function register()
    {
        return view('guest.register');
    }
}
