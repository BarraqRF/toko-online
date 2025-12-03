@extends('template.app')

@section('navbar')

    <div class="w-75 d-block mx-auto my-5">
        <h2>Buat Data Product :</h2>
        <br>
        @if (Session::get('error'))
            <div class="alert alert-danger">{{Session::get('error')}}</div>
        @endif
        {{-- enctype="multipart/form-data" : agar form bisa mengambil data yang bentuknya file --}}
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <div class="row mb-3">
                <div class="col-6">
                    <label for="product_name" class="form-label">Nama Product</label>
                    <input type="text" name="product_name" id="product_name" class="form-control @error('product_name') is-invalid @enderror" placeholder="Nama Product">
                    @error('product_name')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="price_product" class="form-label">Harga Product</label>
                    <input type="numeric" name="price_product" id="price_product" class="form-control @error('price_product') is-invalid @enderror" placeholder="Rp.100.000">
                    @error('price_product')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col-6">
                <label for="category_id" class="form-label">Category</label>
                <select aria-label="Default select example" name="category_id" id="category_id" class="form-select @error('category_id')
                    is-invalid
                @enderror" >
                    <option value="" selected>Pilih Category</option>
                @foreach ( $categories as $key => $item )
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
                </select>
                @error('category_id')
                    <small class="text-danger">{{$message}}</small>
                @enderror
                </div>
                <div class="col-6">
                    <label for="img_url" class="form-label">Image Product</label>
                    <input type="file" name="img_url" id="img_url" class="form-control @error('img_url') is-invalid @enderror">
                    @error('img_url')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Barang</label>
                <textarea type="text" name="description" id="description" rows="5" class="form-control  @error('description') is-invalid @enderror"></textarea>
                @error('description')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>

@endsection
