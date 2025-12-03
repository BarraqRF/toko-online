@extends('template.app')

@section('navbar')
<div class="container mt-5">
    <h3>Edit Data Pelanggan</h3>

    <form action="{{ route('UbahPassword.update', $pelanggan->user_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" value="{{ $pelanggan->password }}" required placeholder="*********">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ $pelanggan->alamat }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
