@extends('layouts.guest.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="bg-white rounded shadow-sm p-4">
                    <h1 class="h3 mb-4">Profil Saya</h1>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first('profile_photo') }}
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('assets admin/images/avatar/avatar-1.jpg') }}"
                            alt="Foto profil {{ $user->name }}" class="rounded-circle"
                            style="width: 128px; height: 128px; object-fit: cover;">
                        <p class="mt-3 mb-1 fw-semibold">{{ $user->name }}</p>
                        <p class="text-muted mb-0">{{ $user->email }}</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="profile_photo" class="form-label">Foto Profil</label>
                            <input type="file" id="profile_photo" name="profile_photo"
                                class="form-control @error('profile_photo') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp" required>
                            @error('profile_photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">JPEG, PNG, JPG, atau WEBP; maksimal 2 MB.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Perbarui Foto Profil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
