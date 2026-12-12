@extends('layout.auth')
@section('title', 'Login')

@section('content')
<h4 class="text-center mb-4">Masuk ke akun Anda</h4>

<form action="{{ route('login.proses') }}" method="POST">
    @csrf
    <div class="form-group mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
    </div>
    <div class="form-group mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="d-flex justify-content-between mt-4 mb-3 align-items-center">
        <div class="form-check custom-checkbox mb-0">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </div>
</form>
<div class="new-account mt-3">
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
