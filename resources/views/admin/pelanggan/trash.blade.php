@extends('template.app')

@section('navbar')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">

    <div class="container mt-5" style="height: 100vh;">

        @if (Session::get('failed'))
            <div class="alert alert-danger p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('failed') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.products.trash') }}" class="btn btn-outline-danger me-2"><i class="bi bi-trash"></i>
                Data Sampah</a>
            <a href="{{ route('admin.products.export') }}" class="btn btn-outline-success me-2"><i
                    class="bi bi-file-earmark-excel"></i> Export Excel</a>
        </div>

        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded shadow-sm text-center">{{ Session::get('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h5 class="card-title mb-3 text-center">Daftar Pelanggan Milik Administrator</h5>
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-success">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pelanggans as $key => $pelanggan)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $pelanggan->name }}</td>
                                <td>{{ $pelanggan->email }}</td>
                                <td>{{ $pelanggan->pelanggan->no_hp }}</td>
                                <td>{{ $pelanggan->pelanggan->alamat }}</td>
                                <td class="d-flex justify-content-center p-5">
                                    <form action="{{ route('admin.pelanggan.restore', $pelanggan->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success"
                                            style="padding: 18px">Kembalikan</button>
                                    </form>
                                    <form action="{{ route('admin.pelanggan.delete_permanent', $pelanggan->id) }}" class="ms-2"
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

