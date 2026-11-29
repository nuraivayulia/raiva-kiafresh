@extends('layouts.guest.app')

@section('content')
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="bg-white rounded p-5 shadow-sm">
                        <h4 class="text-primary text-center">Buat Akun Baru</h4>
                        <h1 class="display-6 text-center mb-4">Register</h1>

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

                        <form action="{{ route('auth.register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control rounded-pill py-3 px-4" id="name"
                                    name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control rounded-pill py-3 px-4" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password"
                                    name="password" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ulangi password" required>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 py-3">Daftar</button>
                        </form>

                        <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('auth') }}">Login</a></p>
                        <p class="text-center mt-2 mb-0"><a href="{{ route('password.request') }}">Lupa password?</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection