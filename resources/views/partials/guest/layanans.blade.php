<div class="container-fluid service py-5" id="services">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;">
            <h4 class="text-primary">Layanan Kami</h4>
            <h2 class="display-4 mb-4">Pilihan Layanan Kia Fresh</h2>
            <p class="mb-0">Pilih layanan laundry sesuai kebutuhan Anda.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse ($layanans as $layanan)
                <div class="col-md-6 col-xl-4">
                    <div class="service-item h-100">
                        <div class="service-img p-3">
                            @if ($layanan->images->isNotEmpty())
                                <div class="row g-2">
                                    @foreach ($layanan->images as $image)
                                        <div class="col-6">
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                class="img-fluid rounded w-100"
                                                style="height: 140px; object-fit: cover;"
                                                alt="Gambar {{ $layanan->nama_layanan }}" loading="lazy">
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <img src="{{ asset('assets guest/img/blog-1.png') }}"
                                    class="img-fluid rounded-top w-100" alt="Gambar layanan belum tersedia">
                            @endif
                        </div>
                        <div class="service-content p-4">
                            <h3 class="h4 mb-3">{{ $layanan->nama_layanan }}</h3>
                            <p class="mb-2">Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }} / kg</p>
                            <p class="mb-0">Estimasi {{ $layanan->estimasi_hari }} hari</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada layanan yang tersedia.</div>
            @endforelse
        </div>
    </div>
</div>
