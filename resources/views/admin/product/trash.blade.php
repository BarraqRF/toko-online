@extends('template.app')

@section('navbar')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">

    <div class="container mt-5" style="height: 100vh;">

        @if (Session::get('success'))
            <div class="alert alert-danger p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary me-2">Kembali</a>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h5 class="card-title mb-3 text-center">Daftar Produk</h5>
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Produk</th>
                            <th>Harga Produk</th>
                            <th>Gambar Produk</th>
                            <th>Deskripsi Produk</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td><strong>Rp{{ number_format($item->price_product, 0, ',', '.') }}</strong></td>
                                <td>
                                    <img src="{{ asset('storage/' . $item->img_url) }}" class="rounded shadow-sm"
                                        width="80" alt="Gambar Produk">
                                </td>
                                <td class="text-center">{{ $item->description }}</td>
                                <td class="d-flex justify-content-center p-5">
                                    <form action="{{ route('admin.products.restore', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success"
                                            style="padding: 18px">Kembalikan</button>
                                    </form>
                                    <form action="{{ route('admin.products.delete_permanent', $item->id) }}" class="ms-2"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

