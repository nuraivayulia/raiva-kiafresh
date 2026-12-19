@extends('layouts.guest.app')

@section('content')
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="bg-white rounded p-5 shadow-sm">
                        <h4 class="text-primary text-center">Pemulihan Akun</h4>
                        <h1 class="display-6 text-center mb-4">Reset Password</h1>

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
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control rounded-pill py-3 px-4" id="email"
                                    name="email" value="{{ old('email', $email) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password"
                                    name="password" required>
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control rounded-pill py-3 px-4" id="password_confirmation"
                                    name="password_confirmation" required>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 py-3">Simpan Password Baru</button>
                        </form>

                        <p class="text-center mt-4 mb-0"><a href="{{ route('auth') }}">Kembali ke Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
