
@extends('layout.admin')
@section('title', 'Reservasi')
@section('page-title', 'Reservasi')
@section('page-subtitle', 'Semua pemesanan lapangan')

@push('styles')
<link href="{{ asset('backend/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
@endpush

@php
    $status = [
        'pending'   => ['label' => 'Menunggu',     'text' => 'text-primary', 'badge' => 'badge-warning'],
        'confirmed' => ['label' => 'Dikonfirmasi', 'text' => 'text-success', 'badge' => 'badge-success'],
        'selesai'   => ['label' => 'Selesai',      'text' => 'text-info',    'badge' => 'badge-info'],
        'batal'     => ['label' => 'Dibatalkan',   'text' => 'text-danger',  'badge' => 'badge-danger'],
    ];

    $bayar = [
        'belum_bayar' => ['label' => 'Belum dibayar', 'badge' => 'badge-warning'],
        'lunas'       => ['label' => 'Lunas',         'badge' => 'badge-success'],
        'gagal'       => ['label' => 'Gagal',         'badge' => 'badge-danger'],
        'kedaluwarsa' => ['label' => 'Kedaluwarsa',   'badge' => 'badge-secondary'],
    ];

    $aktif = request('status');
@endphp

@section('content')

<div class="d-sm-flex mb-lg-4 mb-2">
    <div class="dropdown mb-2 ms-auto me-3">
        <a href="javascript:void(0)"
           class="btn btn-primary btn-rounded light"
           data-bs-toggle="dropdown"
           aria-expanded="false">

            <i class="las la-bolt scale5 me-1"></i>
            {{ $status[$aktif]['label'] ?? 'Semua Status' }}
            <i class="las la-angle-down ms-3"></i>
        </a>

        <div class="dropdown-menu dropdown-menu-center">
            <a class="dropdown-item"
               href="{{ route('admin.reservasi.index', request()->except('status')) }}">
                <span class="text-dark">Semua Status</span>
            </a>

            @foreach ($status as $key => $s)
                <a class="dropdown-item"
                   href="{{ route('admin.reservasi.index', array_merge(request()->query(), ['status' => $key])) }}">
                    <span class="{{ $s['text'] }}">{{ $s['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <form method="GET" class="mb-2">
        @if ($aktif)
            <input type="hidden" name="status" value="{{ $aktif }}">
        @endif

        <input type="date"
               name="tanggal"
               value="{{ request('tanggal') }}"
               onchange="this.form.submit()"
               class="d-inline-block form-control date-button btn btn-primary light btn-rounded">
    </form>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0"
                           id="tabel-reservasi">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Pemesan</th>
                                <th>Lapangan</th>
                                <th>Tanggal &amp; Jam</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach ($reservasi as $r)

                            @php
                                $s = $status[$r['status']] ?? $status['pending'];
                                $b = $bayar[$r['status_bayar']] ?? $bayar['belum_bayar'];
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-nowrap">
                                    #{{ $r['kode'] }}
                                </td>

                                <td>{{ $r['nama'] }}</td>

                                <td class="text-nowrap">
                                    {{ $r['lapangan'] }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($r['tanggal'])->translatedFormat('d F Y') }}
                                    <br>
                                    <small class="text-muted">{{ $r['jam'] }}</small>
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($r['total'], 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge light {{ $s['badge'] }}">
                                        {{ $s['label'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge light {{ $b['badge'] }}">
                                        {{ $b['label'] }}
                                    </span>

                                    @if ($r['metode_bayar'])
                                        <br>
                                        <small class="text-muted">
                                            {{ str_replace('_', ' ', $r['metode_bayar']) }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.reservasi.status', $r['kode']) }}"
                                          method="POST"
                                          class="d-flex flex-wrap gap-1 form-reservasi">

                                        @csrf
                                        @method('PATCH')

                                        @if ($r['status'] === 'pending')
                                            <button type="submit"
                                                    name="status"
                                                    value="confirmed"
                                                    class="btn btn-sm btn-success">
                                                Konfirmasi
                                            </button>
                                        @endif

                                        @if ($r['status'] === 'confirmed')
                                            <button type="submit"
                                                    name="status"
                                                    value="selesai"
                                                    class="btn btn-sm btn-info">
                                                Selesai
                                            </button>
                                        @endif

                                        @if (in_array($r['status'], ['pending', 'confirmed']))
                                            <button type="submit"
                                                    name="status"
                                                    value="batal"
                                                    class="btn btn-sm btn-danger btn-batalkan"
                                                    data-kode="{{ $r['kode'] }}">
                                                <i class="las la-trash-alt"></i>
                                                Batalkan
                                            </button>
                                        @endif

                                        <a href="{{ $r['chat'] }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="btn btn-sm btn-outline-secondary">
                                            Kirim WA
                                        </a>

                                    </form>
                                </td>
                            </tr>

                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script src="{{ asset('backend/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function ($) {

    // DataTables
    $('#tabel-reservasi').DataTable({
        searching: false,
        paging: true,
        ordering: false,
        select: false,
        lengthChange: false,

        language: {
            emptyTable: 'Belum ada reservasi.',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            paginate: {
                previous: '<i class="fa fa-angle-double-left"></i>',
                next: '<i class="fa fa-angle-double-right"></i>'
            }
        }
    });

    // Konfirmasi pembatalan reservasi
    $(document).on('click', '.btn-batalkan', function (e) {

        e.preventDefault();

        const tombol = $(this);
        const form = tombol.closest('form');
        const kode = tombol.data('kode');

        Swal.fire({
            title: 'Konfirmasi Pembatalan',

            html: `
                Apakah Anda yakin untuk membatalkan
                <strong>"Reservasi #${$('<div>').text(kode).html()}"</strong>?
            `,

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Batal',

            reverseButtons: true,

            focusCancel: true

        }).then((result) => {

            if (result.isConfirmed) {

                // Pastikan nilai status yang dikirim adalah batal
                $('<input>')
                    .attr({
                        type: 'hidden',
                        name: 'status',
                        value: 'batal'
                    })
                    .appendTo(form);

                form.trigger('submit');
            }

        });

    });

})(jQuery);
</script>

@endpush
