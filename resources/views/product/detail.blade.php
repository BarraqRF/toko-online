@extends('template.app')

@section('navbar')
<div class="container mt-5 p-4" style="background: #f5f5f5; border-radius: 20px; max-width: 1100px;">

    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="row g-4 align-items-start">

        <div class="col-md-6">
            <img src="{{ asset('storage/' . $product->img_url) }}"
                 class="w-100 shadow-sm"
                 style="border-radius: 20px;"
                 alt="Product Image">
        </div>

        <div class="col-md-6">
            <h3 class="fw-bold text-dark mb-3">
                {{ $product->product_name }}
            </h3>

            <div>
                <i class="bi bi-star-fill" style="color:goldenrod"></i>
                <i class="bi bi-star-fill" style="color:goldenrod"></i>
                <i class="bi bi-star-fill" style="color:goldenrod"></i>
                <i class="bi bi-star-fill" style="color:goldenrod"></i>
                <i class="bi bi-star-half" style="color:goldenrod"></i>
                <small class="text-black"><b>4.8(6)</b></small>
            </div>

            <div class="mb-3">
                <span class="text-secondary fw-semibold">Harga Satuan:</span><br>
                <span id="productPrice" data-price="{{ $product->price_product }}" class="text-danger fw-bold fs-4">
                    Rp {{ number_format($product->price_product, 0, ',', '.') }}
                </span>
            </div>

            <div class="mb-3">
                <span class="text-secondary fw-semibold">Kategori:</span><br>
                <span class="text-dark fw-bold">
                    {{ $product->category->name }}
                </span>
            </div>

            <div>
                <span class="text-secondary fw-semibold">Deskripsi Barang:</span>
                <p class="text-dark mt-1" style="line-height: 1.7;">
                    {{ $product->description }}
                </p>
            </div>

            <div class="mb-4">
                <span class="text-secondary fw-semibold">Jumlah Beli:</span>
                <div class="input-group mt-1" style="width: 150px;">
                    <button class="btn btn-outline-secondary" type="button" id="btn-minus">-</button>
                    <input type="number" class="form-control text-center" value="1" min="1" id="quantityInput" name="quantity_to_buy" aria-label="Quantity" readonly>
                    <button class="btn btn-outline-secondary" type="button" id="btn-plus">+</button>
                </div>
            </div>

            <div class="mb-4 p-3 rounded" style="background: #e9ecef;">
                <span class="text-secondary fw-semibold">Total Harga:</span><br>
                <span id="totalPrice" class="text-success fw-bold fs-3">
                    Rp {{ number_format($product->price_product, 0, ',', '.') }}
                </span>
            </div>

            <div class="d-flex gap-2">
                @auth('web')
                <form action="{{ route('orders.store') }}" method="POST" class="w-100">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                    <input type="hidden" name="quantity" id="hiddenQuantitySubmit" value="1">

                    <button type="submit" class="w-100 p-2 rounded bg-success text-white border-0 fw-bold">
                        Buat pesanan
                    </button>
                </form>
                @else
                <div class="alert alert-warning w-100 text-center py-2" role="alert">
                    Silakan <a href="{{ route('login') }}" class="alert-link">Login</a> untuk membuat pesanan.
                </div>
                @endauth
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantityInput');
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        const productPriceElement = document.getElementById('productPrice');
        const totalPriceElement = document.getElementById('totalPrice');
        const hiddenQuantity = document.getElementById('hiddenQuantitySubmit');
        const unitPrice = parseFloat(productPriceElement.getAttribute('data-price'));

        function formatRupiah(number) {
            if (isNaN(number)) return 'Rp 0';
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function updateTotalPrice() {
            let quantity = parseInt(quantityInput.value);
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1;
                quantityInput.value = 1;
            }

            const totalPrice = unitPrice * quantity;
            totalPriceElement.textContent = formatRupiah(totalPrice);
            if(hiddenQuantity) {
                hiddenQuantity.value = quantity;
            }
        }

        if (btnMinus && btnPlus && quantityInput) {
            btnMinus.addEventListener('click', function() {
                let currentQuantity = parseInt(quantityInput.value);
                if (currentQuantity > 1) {
                    quantityInput.value = currentQuantity - 1;
                    updateTotalPrice();
                }
            });

            btnPlus.addEventListener('click', function() {
                let currentQuantity = parseInt(quantityInput.value);
                quantityInput.value = currentQuantity + 1;
                updateTotalPrice();
            });
        }

        updateTotalPrice();
    });
</script>
@endsection
