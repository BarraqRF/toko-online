@extends('template.app')

@section('navbar')

    <div class="w-75 d-block mx-auto my-5">
        <h3>Edit Data Product:</h3>
        <br>
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        <form action="{{ route('admin.products.update', $product->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-6">
                    <label for="product_name" class="form-label">Nama Product</label>
                    <input type="text" name="product_name" id="product_name" placeholder="Nama Product"
                        class="form-control @error('product_name') is-invalid @enderror"
                        value="{{ old('product_name', $product->product_name) }}">
                    @error('product_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-6">
                    <label for="price_product" class="form-label">Harga Product</label>
                    <input type="text" name="price_product" id="price_product" placeholder="Rp.100.000"
                        class="form-control @error('price_product') is-invalid @enderror"
                        value="{{ old('price_product', $product->price_product) }}">
                    @error('price_product')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-6">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" id="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">Pilih Category</option>
                        @foreach ($categories as $img)
                            <option value="{{ $img->id }}" {{ (old('category_id', $product->category_id) == $img->id) ? 'selected' : '' }}>
                                {{ $img->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-6">
                    <label for="img_url" class="form-label">Image Product</label>
                    <input type="file" name="img_url" id="img_url" class="form-control @error('img_url') is-invalid @enderror">
                    @error('img_url')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @if ($product->img_url)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $product->img_url) }}" width="120" class="rounded">
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Barang</label>
                <textarea name="description" id="description" rows="5"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>

@endsection
