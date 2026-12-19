<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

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

    public function register(Request $request): RedirectResponse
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

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Pelanggan',
        ]);

        $token = Password::createToken($user);
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
        $user->notify(new WelcomeUser($resetUrl));

        return redirect()->route('auth')
            ->with('success', 'Registrasi berhasil! Tautan reset password telah dikirim ke email Anda.');
    }

    // --- LOGIN WITH GOOGLE ---
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();

        if (! is_string($googleUser->email) || $googleUser->email === '') {
            return redirect()->route('auth')
                ->with('error', 'Google tidak memberikan alamat email yang dapat digunakan.');
        }

        $user = User::where('email', $googleUser->email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->name ?: $googleUser->email,
                'email' => $googleUser->email,
                'password' => Hash::make(Str::random(16)),
                'role' => 'Pelanggan',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        session(['last_login' => now()]);

        if ($user->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    // --- HALAMAN & PROSES LUPA PASSWORD ---
    public function forgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink($request->only('email'));

        return redirect()->route('auth')
            ->with('success', 'Jika email terdaftar, tautan reset password akan dikirim.');
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('auth')
                ->with('success', 'Password berhasil diubah! Silahkan login dengan password baru.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan reset password tidak valid atau sudah kedaluwarsa.']);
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
