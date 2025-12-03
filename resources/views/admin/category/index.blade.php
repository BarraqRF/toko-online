@extends('template.app')

@section('navbar')
<link rel="stylesheet" href="{{ asset('css/table.css') }}">

    <div class="container mt-5" style="height: 100vh;">

        @if (Session::get('failed'))
            <div class="alert alert-danger p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('failed') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Data</a>
        </div>

        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h5 class="card-title mb-3 text-center">Daftar Kategori</h5>
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Kategori</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $key => $category)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a href="{{ route('admin.products.edit', $category->id) }}" class="btn btn-primary ">Edit</a>
                                        <form action="{{ route('admin.products.delete', $category->id) }}" method="POST">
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

