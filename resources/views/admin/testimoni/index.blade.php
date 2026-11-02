@extends('layouts.admin.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Testimoni</h1>
        <p>Kelola ulasan pelanggan</p>
    </div>
    <a href="{{ route('admin.testimoni.create') }}" class="primary-btn">Tambah Testimoni</a>
</div>

<div class="summary-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                    <tr>
                        <th>#</th>
                        <th>Pelanggan</th>
                        <th>Ulasan</th>
                        <th>Rating</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
            </thead>
            <tbody>
                    @forelse ($testimonis as $testimoni)
                        <tr>
                            <td>{{ $testimonis->firstItem() + $loop->index }}</td>
                            <td>{{ $testimoni->nama_pelanggan ?? 'Pelanggan dihapus' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($testimoni->ulasan, 100) }}</td>
                            <td>{{ $testimoni->rating }}/5</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($testimoni->created_at)->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.testimoni.edit', $testimoni->id) }}" class="btn btn-sm btn-light border">Edit</a>
                                <form action="{{ route('admin.testimoni.destroy', $testimoni->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data testimoni.</td>
                        </tr>
                    @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $testimonis->links() }}</div>
</div>
@endsection