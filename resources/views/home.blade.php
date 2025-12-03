@extends('template.app')

@section('navbar')

<div class="container mt-4">

    <div id="heroCarousel" class="carousel slide mb-5 shadow-lg rounded-3 overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-bs-slide="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-bs-slide="Slide 3"></button>
        </div>
        <div class="carousel-inner" style="max-height: 450px;">
            <div class="carousel-item active">
                <img src="https://placehold.co/1200x450/0d6efd/ffffff?text=DISKON+BESAR+50%25" class="d-block w-100" alt="Promosi Besar 50%">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-2 rounded-3">
                    <h5>Promo Akhir Tahun!</h5>
                    <p>Dapatkan diskon hingga 50% untuk semua kategori.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://placehold.co/1200x450/198754/ffffff?text=Gratis+Ongkir+Tanpa+Minimum" class="d-block w-100" alt="Gratis Ongkir">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-2 rounded-3">
                    <h5>Gratis Ongkir Seluruh Indonesia</h5>
                    <p>Khusus bulan ini, nikmati pengiriman gratis tanpa minimum pembelian.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://placehold.co/1200x450/ffc107/000000?text=Produk+Baru+Tersedia" class="d-block w-100" alt="Produk Baru">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-2 rounded-3">
                    <h5>Koleksi Musim Dingin Terbaru</h5>
                    <p>Lihat sekarang dan temukan gaya favorit Anda!</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <h2 class="text-center mb-4 border-bottom pb-2">Produk Unggulan Hari Ini</h2>
    <div class="row mb-5">

        @forelse($products as $product)
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card shadow-sm h-100 product-card">

                <img src="{{ asset('storage/' . $product->img_url) }}" alt="">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->product_name }}</h5>

                    <p class="card-text text-danger fs-5 fw-bold mt-auto">
                        {{ 'Rp ' . number_format($product->price_product, 0, ',', '.') }}
                    </p>

                    <div class="d-grid gap-2">
                        <a href="{{ route('product.detail', $product->id) }}" class="btn btn-primary">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
        @empty

            <div class="col-12 text-center py-5">
                <div class="alert alert-warning" role="alert">
                    Belum ada produk unggulan yang tersedia saat ini.
                </div>
            </div>
        @endforelse

    </div>


</div>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        transition: all 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }
    .carousel-item img {
        object-fit: cover;
    }
</style>
@endsection
