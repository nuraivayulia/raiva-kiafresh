@extends('layouts.admin.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Pesanan</h1>
        <p>Perbarui detail pesanan laundry</p>
    </div>
</div>

<div class="summary-card">
    <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="pelanggan_id" class="form-label">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                @foreach ($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id', $pesanan->pelanggan_id) == $pelanggan->id)>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
            @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="layanan_id" class="form-label">Layanan</label>
            <select id="layanan_id" name="layanan_id" class="form-select @error('layanan_id') is-invalid @enderror" required>
                @foreach ($layanans as $layanan)
                    <option value="{{ $layanan->id }}" @selected(old('layanan_id', $pesanan->layanan_id) == $layanan->id)>
                        {{ $layanan->nama_layanan }}
                    </option>
                @endforeach
            </select>
            @error('layanan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="status_pesanan" class="form-label">Status Pesanan</label>
            <select id="status_pesanan" name="status_pesanan" class="form-select @error('status_pesanan') is-invalid @enderror" required>
                @foreach (['Menunggu', 'Proses', 'Selesai', 'Dibatalkan'] as $status)
                    <option value="{{ $status }}" @selected(old('status_pesanan', $pesanan->status_pesanan) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status_pesanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="primary-btn">Perbarui</button>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection
