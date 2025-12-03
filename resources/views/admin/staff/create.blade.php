@extends('template.app')

@section('navbar')
    <div class="w-75 d-block mx-auto mt-3 p-4 card" style="position: absolute; left: 195px; top:18%">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex">
            <h4 class="mb-5">Pengguna / Data / Staff</h4>
        </div>
            <h5 style="position: absolute; left:45%; top:12%">Buat Data Staff</h5>
        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" @error('name') is-invalid @enderror
                    value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control" @error('name') is-invalid @enderror
                    value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                    @error('name') is-invalid @enderror value="{{ old('password') }}">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>
@endsection

