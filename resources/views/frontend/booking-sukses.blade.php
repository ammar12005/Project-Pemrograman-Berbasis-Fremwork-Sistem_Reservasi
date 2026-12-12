@extends('layout.frontend')
@section('title', 'Booking Berhasil')
@section('breadcrumb', 'Booking Berhasil')

@section('content')
<section class="section_padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="mb-2">Booking berhasil dikirim</h3>
                        <p class="mb-4">Simpan kode reservasi Anda, lalu selesaikan pembayaran di bawah.</p>

                        <div id="pesan-bayar" class="alert d-none"></div>

                        <table class="table table-borderless mb-4">
                            <tr><td width="35%">Kode</td><td><strong>{{ $reservasi->kode }}</strong></td></tr>
                            <tr><td>Nama</td><td>{{ $reservasi->nama }}</td></tr>
                            <tr><td>No. WhatsApp</td><td>{{ $reservasi->phone }}</td></tr>
                            <tr><td>Lapangan</td><td>{{ $reservasi->lapangan->nama }}</td></tr>
                            <tr><td>Tanggal</td><td>{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y') }}</td></tr>
                            <tr><td>Jam</td><td>{{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }}</td></tr>
                            <tr><td>Total</td><td><strong>Rp {{ number_format($reservasi->total, 0, ',', '.') }}</strong></td></tr>
                            <tr>
                                <td>Status</td>
                                <td>
                                    @php
                                        [$badge, $labelStatus] = match($reservasi->status) {
                                            'confirmed' => ['badge-success', 'Dikonfirmasi'],
                                            'selesai'   => ['badge-success', 'Selesai'],
                                            'batal'     => ['badge-danger', 'Dibatalkan'],
                                            default     => ['badge-warning', 'Menunggu'],
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $labelStatus }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Pembayaran</td>
                                <td>
                                    @php
                                        [$badgeBayar, $labelBayar] = match($reservasi->status_bayar) {
                                            'lunas'       => ['badge-success', 'Lunas'],
                                            'gagal'       => ['badge-danger', 'Gagal'],
                                            'kedaluwarsa' => ['badge-secondary', 'Kedaluwarsa'],
                                            default       => ['badge-warning', 'Belum dibayar'],
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeBayar }}">{{ $labelBayar }}</span>
                                    @if ($reservasi->metode_bayar)
                                        <small class="text-muted">({{ str_replace('_', ' ', $reservasi->metode_bayar) }})</small>
                                    @endif
                                </td>
                            </tr>
                            @if ($reservasi->catatan)
                                <tr><td>Catatan</td><td>{{ $reservasi->catatan }}</td></tr>
                            @endif
                        </table>

                        @if ($reservasi->status_bayar === 'lunas')
                            <div class="mb-4 p-3" style="background:#e9f7ef; border-radius:6px;">
                                <strong>Pembayaran diterima.</strong> Sampai jumpa di lapangan!
                            </div>
                        @elseif ($reservasi->status !== 'batal')
                            <div class="mb-4 p-3" style="background:#fff7ef; border-radius:6px;">
                                <h5 class="mb-3">Cara Pembayaran</h5>
                                <p class="mb-2"><strong>Bayar online</strong><br>
                                Virtual Account BCA dan metode lain, lewat popup pembayaran.</p>
                                <button type="button" id="btn-bayar" class="btn_2 mb-2 mr-2">Bayar Sekarang</button>
                                @if ($reservasi->order_id)
                                    <button type="button" id="btn-cek" class="btn_2 mb-3" style="background:#444756;">Cek Status Pembayaran</button>
                                @endif
                            </div>
                        @endif

                        <div class="d-flex flex-wrap">
                            @if ($reservasi->status_bayar !== 'lunas')
                                <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn_2 mr-2 mb-2">Konfirmasi via WhatsApp</a>
                            @endif
                            <a href="{{ route('home') }}" class="btn_2 mb-2" style="background:#444756;">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($reservasi->status_bayar !== 'lunas' && $reservasi->status !== 'batal')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        (function () {
            var tombol    = document.getElementById('btn-bayar');
            var tombolCek = document.getElementById('btn-cek');
            var kotak     = document.getElementById('pesan-bayar');
            if (!tombol) return;

            var urlToken = @json(route('pembayaran.token', $reservasi->kode));
            var urlCek   = @json(route('pembayaran.cek', $reservasi->kode));
            var csrf     = @json(csrf_token());

            function tampil(teks, jenis) {
                kotak.className = 'alert alert-' + jenis;
                kotak.textContent = teks;
            }

            function post(url) {
                return fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                }).then(function (res) {
                    return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                });
            }

            // Tanya Midtrans lewat server kita; muat ulang halaman kalau sudah lunas
            function cekStatus(senyap) {
                return post(urlCek).then(function (hasil) {
                    if (!hasil.ok) {
                        if (!senyap) tampil(hasil.data.message || 'Gagal cek status.', 'danger');
                        return;
                    }
                    if (hasil.data.status_bayar === 'lunas') {
                        window.location.reload();
                    } else if (!senyap) {
                        tampil('Pembayaran belum diterima. Selesaikan pembayaran, lalu cek lagi.', 'warning');
                    }
                }).catch(function () {
                    if (!senyap) tampil('Tidak bisa terhubung ke server. Coba lagi.', 'danger');
                });
            }

            tombol.addEventListener('click', function () {
                tombol.disabled = true;
                tombol.textContent = 'Memuat...';

                post(urlToken).then(function (hasil) {
                    tombol.disabled = false;
                    tombol.textContent = 'Bayar Sekarang';

                    if (!hasil.ok) {
                        tampil(hasil.data.message || 'Gagal memulai pembayaran.', 'danger');
                        return;
                    }

                    window.snap.pay(hasil.data.token, {
                        onSuccess: function () { cekStatus(true).then(function () { window.location.reload(); }); },
                        onPending: function () { window.location.reload(); },
                        onError:   function () { tampil('Pembayaran gagal. Silakan coba lagi.', 'danger'); },
                        onClose:   function () { cekStatus(true); }
                    });
                }).catch(function () {
                    tombol.disabled = false;
                    tombol.textContent = 'Bayar Sekarang';
                    tampil('Tidak bisa terhubung ke server. Coba lagi.', 'danger');
                });
            });

            if (tombolCek) {
                tombolCek.addEventListener('click', function () {
                    tombolCek.disabled = true;
                    cekStatus(false).then(function () { tombolCek.disabled = false; });
                });
            }
        })();
    </script>
@endif
@endsection
