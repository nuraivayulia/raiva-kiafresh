@extends('layouts.admin.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Testimoni</h1>
        <p>Catat ulasan pelanggan</p>
    </div>
</div>

<div class="summary-card">
    <form action="{{ route('admin.testimoni.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="pelanggan_id" class="form-label">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                <option value="">Pilih pelanggan</option>
                @foreach ($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id') == $pelanggan->id)>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
            @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="ulasan" class="form-label">Ulasan</label>
            <textarea id="ulasan" name="ulasan" rows="4" class="form-control @error('ulasan') is-invalid @enderror" required>{{ old('ulasan') }}</textarea>
            @error('ulasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                <option value="">Pilih rating</option>
                @foreach (range(1, 5) as $rating)
                    <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} / 5</option>
                @endforeach
            </select>
            @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="primary-btn">Simpan</button>
            <a href="{{ route('admin.testimoni.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
    @if ($pelanggans->isEmpty())
        <p class="text-muted mt-3 mb-0">Tambahkan pelanggan sebelum membuat testimoni.</p>
    @endif
</div>
@endsection
