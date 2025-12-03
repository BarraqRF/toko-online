@extends('template.app')

@section('navbar')
<div class="container mt-5">
    <h2 class="text-white mb-4 fw-bold">Daftar Pesanan Anda</h2>

    @if (Session::get('success'))
        <div class="alert alert-success p-3 rounded shadow-sm">{{ Session::get('success') }}</div>
    @endif

    @if (Session::get('error'))
        <div class="alert alert-danger p-3 rounded shadow-sm">{{ Session::get('error') }}</div>
    @endif

    @if ($orders->isEmpty())
        <div class="alert alert-info text-center">
            Anda belum memiliki pesanan. Ayo mulai belanja!
        </div>
    @else
        <div class="card shadow-lg border-0 rounded-3 bg-dark text-white">
            <div class="card-body p-0">
                <div class="accordion accordion-flush" id="orderAccordion">
                    @foreach ($orders as $key => $order)
                        <div class="accordion-item bg-dark border-secondary">
                            <h2 class="accordion-header" id="heading{{ $order->id }}">
                                <button class="accordion-button bg-secondary text-white fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $order->id }}" aria-expanded="false" aria-controls="collapse{{ $order->id }}">
                                    <span class="me-3">#{{ $key + 1 }}</span>
                                    <span class="fw-bold me-5">Kode: {{ $order->code }}</span>
                                    <span class="badge bg-success me-5">Status: Selesai</span>
                                    <span class="ms-auto text-end me-3">Tanggal: {{ $order->created_at->timezone('Asia/Jakarta')->format('m/d/Y, H:i') }}</span>
                                </button>
                            </h2>
                            <div id="collapse{{ $order->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $order->id }}" data-bs-parent="#orderAccordion">
                                <div class="accordion-body p-4 text-white">
                                    <h5 class="fw-bold text-success mb-3">Detail Produk:</h5>

                                    @php
                                        $totalPrice = 0;
                                    @endphp

                                    <ul class="list-group list-group-flush mb-4">
                                        @if ($order->orderItems->isNotEmpty())
                                            @foreach ($order->orderItems as $item)
                                                @php
                                                    $subtotal = $item->quantity * $item->price;
                                                    $totalPrice += $subtotal;
                                                @endphp
                                                <li class="list-group-item bg-dark d-flex justify-content-between align-items-center border-secondary text-white">
                                                    <span class="me-auto d-flex flex-column">
                                                         <span class="fw-semibold">{{ $item->product->product_name ?? 'Produk Dihapus' }}</span>
                                                         <small class="text-secondary">
                                                            {{ $item->quantity }} pcs x Rp {{ number_format($item->price_product, 0, ',', '.') }}
                                                        </small>
                                                    </span>
                                                    <span class="fw-bold text-warning">
                                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="list-group-item bg-dark border-secondary text-white text-center">
                                                <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Detail item pesanan tidak ditemukan atau relasi gagal.
                                            </li>
                                        @endif
                                    </ul>

                                    <div class="d-flex justify-content-between align-items-center fw-bold fs-5 border-top pt-3">
                                        <span>TOTAL PEMBAYARAN:</span>
                                        <span class="text-success">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                                    </div>

                                    <hr class="border-secondary">
                                    <small class="text-muted">ID Pesanan Internal: {{ $order->id }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
