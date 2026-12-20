
<div class="col-md-6 col-xl-4 mb-4">
    <div class="card h-100 shadow-sm">
        <img src="{{ $l->gambar ? asset('storage/' . $l->gambar) : asset('landing/img/upcoming_event_1.png') }}"
             class="card-img-top"
             alt="{{ $l->nama }}"
             style="height: 220px; object-fit: cover;">

        <div class="card-body">
            <h5 class="card-title">{{ $l->nama }}</h5>

            <p class="text-muted mb-2">
                <span class="ti-layout-grid2"></span> {{ $l->lantai }}
            </p>

            <p class="mb-3">
                <strong>Rp {{ number_format($l->harga, 0, ',', '.') }}</strong> / jam
            </p>

            <a href="{{ route('booking.create', ['lapangan' => $l->id]) }}"
               class="btn_2">
                Booking
            </a>
        </div>
    </div>
</div>
