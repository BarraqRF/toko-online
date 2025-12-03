@extends('template.app')

@section('navbar')
<link rel="stylesheet" href="{{ asset('css/table.css') }}">

    <div class="container mt-5" style="height: 100vh;">

        @if (Session::get('failed'))
            <div class="alert alert-danger p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('failed') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.products.trash') }}" class="btn btn-outline-secondary me-2"><i class="bi bi-trash"></i> Data Sampah</a>
            <a href="{{ route('admin.products.export') }}" class="btn btn-outline-secondary me-2"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Data</a>
        </div>

        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('success') }}</div>
        @endif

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
                        @foreach ($products as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td><strong>Rp{{ number_format($item->price_product, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if ($item->img_url)
                                        <img src="{{ asset('storage/' . $item->img_url) }}" class="rounded shadow-sm" width="80" alt="Gambar Produk">
                                    @else
                                        <span class="text-muted fst-italic">Tidak Ada Gambar</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->description }}</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a href="{{ route('admin.products.edit', $item->id) }}" class="btn btn-primary ">Edit</a>
                                        <form action="{{ route('admin.products.delete', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger ">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

