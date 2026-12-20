<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\Testimoni;

class GuestController extends Controller
{
    public function home()
    {
        $testimonis = Testimoni::with('pelanggan')->latest()->take(3)->get();
        $pesanans = Pesanan::with('layanan')->latest()->take(5)->get();
        $layanans = Layanan::with('images')->latest()->get();

        return view('guest.home', compact('testimonis', 'pesanans', 'layanans'));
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
