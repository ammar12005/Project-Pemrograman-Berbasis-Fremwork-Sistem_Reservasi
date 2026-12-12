<?php

use App\Http\Controllers\Admin\LapanganController;
use App\Http\Controllers\Admin\ReservasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Models\Lapangan;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Route;

// ------------------------- FRONTEND (template Basketball) -------------------------
Route::get('/', fn () => view('frontend.home', [
    'lapangan' => Lapangan::where('aktif', true)->get(),
]))->name('home');

Route::view('/tentang', 'frontend.tentang')->name('tentang');
Route::view('/galeri', 'frontend.galeri')->name('galeri');
Route::view('/kontak', 'frontend.kontak')->name('kontak');

Route::get('/lapangan', fn () => view('frontend.lapangan', [
    'lapangan' => Lapangan::where('aktif', true)->get(),
]))->name('lapangan.index');

// Form booking bisa dibuka siapa saja. Cek login dilakukan di BookingController@store
// (isian disimpan dulu, lalu pengguna diarahkan ke login dan kembali ke form).
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/sukses/{kode}', [BookingController::class, 'sukses'])
    ->name('booking.sukses')
    ->middleware('auth');

// ------------------------- PEMBAYARAN (Midtrans) -------------------------
Route::post('/pembayaran/{kode}/token', [PembayaranController::class, 'token'])
    ->name('pembayaran.token')
    ->middleware('auth');

Route::post('/pembayaran/{kode}/cek', [PembayaranController::class, 'cekStatus'])
    ->name('pembayaran.cek')
    ->middleware('auth');

// Webhook dari Midtrans (tanpa login, tanpa CSRF)
Route::post('/pembayaran/notifikasi', [PembayaranController::class, 'notifikasi'])
    ->name('pembayaran.notifikasi');

// ------------------------- AUTH (template Sego) -------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses')
        ->middleware('throttle:5,1');

    // Register pelanggan
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ------------------------- ADMIN (template Sego) -------------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $bulanIni = Reservasi::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->whereIn('status', ['confirmed', 'selesai']);

        return view('admin.dashboard', [
            'totalLapangan'    => Lapangan::count(),
            'reservasiHariIni' => Reservasi::whereDate('tanggal', today())->count(),
            'totalReservasi'   => Reservasi::count(),
            'totalPelanggan'   => Reservasi::distinct('phone')->count('phone'),
            'pending'          => Reservasi::where('status', 'pending')->count(),
            'pendapatan'       => $bulanIni->sum('total'),
        ]);
    })->name('dashboard');

    Route::resource('lapangan', LapanganController::class);

    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{kode}/status', [ReservasiController::class, 'updateStatus'])->name('reservasi.status');
});
