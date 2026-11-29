<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --- HALAMAN LOGIN ---
    public function index()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'Admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('guest.login');
    }

    // --- PROSES LOGIN ---
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session(['last_login' => now()->format('d M Y H:i')]);

            if (Auth::user()->role === 'Admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang, Admin!');
            }

            return redirect()->route('home')
                ->with('success', 'Login berhasil!');
        }

        return redirect()->route('auth')
            ->with('error', 'Email atau password salah!')
            ->withInput($request->only('email'));
    }

    // --- HALAMAN & PROSES REGISTER (Otomatis Role Pelanggan) ---
    public function registerForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'Admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('guest.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Pelanggan',
        ]);

        return redirect()->route('auth')
            ->with('success', 'Registrasi berhasil! Silahkan login.');
    }

    // --- HALAMAN & PROSES LUPA PASSWORD ---
    public function forgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.exists' => 'Email tersebut tidak terdaftar.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth')
            ->with('success', 'Password berhasil diubah! Silahkan login dengan password baru.');
    }

    // --- LOGOUT ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth')
            ->with('success', 'Anda telah logout.');
    }
}
