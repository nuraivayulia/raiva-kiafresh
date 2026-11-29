@extends('layouts.guest.app')

@section('content')
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="bg-white rounded p-5 shadow-sm">
                        <h4 class="text-primary text-center">Pemulihan Akun</h4>
                        <h1 class="display-6 text-center mb-4">Lupa Password</h1>

                        @if (session('success'))
                            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Terdaftar</label>
                                <input type="email" class="form-control rounded-pill py-3 px-4" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="Masukkan email terdaftar" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password"
                                    name="password" placeholder="Masukkan password baru" required>
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ulangi password baru" required>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 py-3">Reset Password</button>
                        </form>

                        <p class="text-center mt-4 mb-0">Ingat password kamu? <a href="{{ route('auth') }}">Kembali ke Login</a></p>
                        <p class="text-center mt-2 mb-0">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection