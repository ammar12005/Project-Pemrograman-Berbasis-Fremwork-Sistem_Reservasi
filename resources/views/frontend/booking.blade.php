@extends('layout.frontend')
@section('title', 'Booking')
@section('breadcrumb', 'Booking')

@section('content')
<section class="section_padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Catatan khusus untuk tamu yang belum login --}}
                @guest
                    <div class="alert alert-info mb-4">
                        <i class="fa fa-info-circle"></i>
                        <strong>Info:</strong> Anda dapat mengisi formulir di bawah ini terlebih dahulu. Saat menekan tombol <strong>Kirim Booking</strong>, Anda akan diarahkan untuk login/daftar terlebih dahulu sebelum reservasi disimpan.
                    </div>
                @endguest

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Pemesan</label>
                        {{-- Otomatis terisi nama user jika sudah login --}}
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', auth()->user()->name ?? '') }}" required>
                    </div>
                    <div class="form-group">
                        <label>No. WhatsApp</label>
                        {{-- Otomatis terisi nomor HP/WA user jika sudah login --}}
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Lapangan</label>
                        <select name="lapangan_id" class="form-control" required>
                            <option value="">-- Pilih lapangan --</option>
                            @foreach ($lapangan as $l)
                                <option value="{{ $l['id'] }}" @selected(old('lapangan_id', request('lapangan')) == $l['id'])>
                                    {{ $l['nama'] }} - Rp {{ number_format($l['harga'], 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('tanggal') }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Durasi (jam)</label>
                            <select name="durasi" class="form-control">
                                @foreach ([1, 2, 3, 4] as $d)
                                    <option value="{{ $d }}" @selected(old('durasi') == $d)>{{ $d }} jam</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Catatan (opsional)</label>
                        <textarea name="catatan" rows="3" class="form-control">{{ old('catatan') }}</textarea>
                    </div>
                    <button type="submit" class="btn_1 border-0">Kirim Booking</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
