@extends('layouts.admin.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Pesanan</h1>
        <p>Kelola pesanan Kia Fresh Laundry</p>
    </div>
    <a href="{{ route('admin.pesanan.create') }}" class="primary-btn">Buat Pesanan</a>
</div>

<div class="summary-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr>
                        <td>{{ $pesanans->firstItem() + $loop->index }}</td>
                        <td>{{ $pesanan->pelanggan->nama ?? 'Pelanggan dihapus' }}</td>
                        <td>{{ $pesanan->layanan->nama_layanan ?? 'Layanan dihapus' }}</td>
                        <td>
                            <span class="badge {{ $pesanan->status_pesanan === 'Selesai' ? 'bg-success' : ($pesanan->status_pesanan === 'Proses' ? 'bg-warning text-dark' : ($pesanan->status_pesanan === 'Dibatalkan' ? 'bg-danger' : 'bg-secondary')) }}">
                                {{ $pesanan->status_pesanan }}
                            </span>
                        </td>
                        <td>{{ $pesanan->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.pesanan.edit', $pesanan) }}" class="btn btn-sm btn-light border">Edit</a>
                            <form action="{{ route('admin.pesanan.destroy', $pesanan) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pesanans->links() }}</div>
</div>
@endsection