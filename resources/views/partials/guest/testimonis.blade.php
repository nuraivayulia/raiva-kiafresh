<section class="container-fluid testimonial py-5">
    <div class="container py-4">
        <div class="text-center mx-auto pb-4" style="max-width: 800px;">
            <h4 class="text-primary">Testimoni</h4>
            <h2 class="display-6 mb-3">Ulasan Pelanggan</h2>
        </div>
        <div class="row g-4">
            @forelse ($testimonis as $testimoni)
                <div class="col-md-4">
                    <div class="testimonial-item bg-white rounded p-4 h-100">
                        <p class="mb-3">"{{ $testimoni->ulasan }}"</p>
                        <div class="text-primary mb-2" aria-label="Rating {{ $testimoni->rating }} dari 5">
                            {{ str_repeat('★', (int) $testimoni->rating) }}{{ str_repeat('☆', 5 - (int) $testimoni->rating) }}
                        </div>
                        <strong>{{ $testimoni->pelanggan->nama ?? 'Pelanggan Kia Fresh' }}</strong>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada testimoni.</div>
            @endforelse
        </div>
    </div>
</section>
