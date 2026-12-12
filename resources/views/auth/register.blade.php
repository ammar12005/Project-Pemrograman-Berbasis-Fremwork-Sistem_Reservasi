@extends('layout.auth')
@section('title', 'Daftar')

@section('content')
<h4 class="text-center mb-4">Buat akun baru</h4>

<form action="{{ route('register.proses') }}" method="POST" novalidate>
    @csrf

    <div class="form-group mb-3">
        <label class="form-label" for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Nama lengkap" autocomplete="name" required autofocus>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="email@contoh.com" autocomplete="email" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group mb-3">
        <label class="form-label" for="phone">No. HP</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
               class="form-control @error('phone') is-invalid @enderror"
               placeholder="08xxxxxxxxxx" inputmode="tel" autocomplete="tel">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Minimal 8 karakter" autocomplete="new-password" required>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group mb-3">
        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               class="form-control" placeholder="Ulangi password"
               autocomplete="new-password" required>
    </div>

    <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </div>
</form>

<div class="new-account mt-3">
    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
