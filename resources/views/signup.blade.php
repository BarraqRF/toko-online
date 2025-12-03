@extends('template.app')

@section('navbar')
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: calc(100vh - 60px);">
        <div class="card shadow-lg p-4" style="width: 650px; border-radius: 15px;">
            <div class="text-center ">
                <h3>Create Account</h3>
                <p>Arleady have on account?<a href="{{ route('login') }}">Log in</a></p>
            </div>
            <form action="{{ route('signup.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="Name" class="form-label">Nama Lengkap :</label>
                        <input type="Name" class="form-control @error('enter_name') is-invalid @enderror"
                            name="enter_name" value="{{ old('enter_name') }}" id="enter_name" placeholder="Enter Name">
                        @error('enter_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label for="email" class="form-label">Email address :</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" id="email" placeholder="Enter email">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label for="no_hp" class="form-label">Number Handphone :</label>
                        <input type="numeric" class="form-control @error('no_hp') is-invalid @enderror" name="no_hp"
                            value="{{ old('no_hp') }}" id="no_hp" placeholder="+62">
                        @error('no_hp')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label for="alamat" class="form-label">Alamat :</label>
                        <input type="textarea" class="form-control @error('alamat') is-invalid @enderror"
                            value="{{ old('alamat') }}" id="alamat" placeholder="Enter alamat" name="alamat">
                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password :</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        value="{{ old('password') }}" id="password" placeholder="Enter password" name="password">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign up</button>
            </form>
        </div>
    </div>
@endsection
