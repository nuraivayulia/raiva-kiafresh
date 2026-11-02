<section class="container-fluid bg-light py-5">
    <div class="container py-4">
        <div class="text-center mx-auto pb-4" style="max-width: 800px;">
            <h4 class="text-primary">Pesanan</h4>
            <h2 class="display-6 mb-3">Pesanan Terbaru</h2>
        </div>
        <div class="row g-3">
            @forelse ($pesanans as $pesanan)
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white rounded p-4 h-100 shadow-sm">
                        <h5>{{ $pesanan->layanan->nama_layanan ?? 'Layanan' }}</h5>
                        <p class="mb-2">
                            Status:
                            <span
                                class="badge {{ $pesanan->status_pesanan === 'Selesai' ? 'bg-success' : ($pesanan->status_pesanan === 'Proses' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ $pesanan->status_pesanan }}
                            </span>
                        </p>
                        <small class="text-muted">{{ $pesanan->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>
</section>