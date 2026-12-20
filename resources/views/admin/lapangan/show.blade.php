@extends('layout.admin')
@section('title', 'Detail Lapangan')
@section('page-title', 'Detail Lapangan')
@section('page-subtitle', 'Informasi lengkap lapangan badminton')

@section('content')
<div class="d-sm-flex mb-lg-4 mb-2 align-items-center">
    <h4 class="mb-2 me-auto">{{ $lapangan->nama }}</h4>
    <div>
        <a href="{{ route('admin.lapangan.edit', $lapangan) }}" class="btn btn-warning btn-rounded mb-2 me-2">
            <i class="fa fa-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.lapangan.index') }}" class="btn btn-secondary btn-rounded mb-2">
            <i class="fa fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                @if ($lapangan->gamabar)
                    <div class="mb-4">
                        <img src="{{ Storage::url($lapangan->gambar) }}"
                             alt="{{ $lapangan->nama }}"
                             class="img-fluid rounded"
                             style="max-height: 300px; object-fit: cover;">
                    </div>
                @endif

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="30%">Nama Lapangan</th>
                        <td><strong>{{ $lapangan->nama }}</strong></td>
                    </tr>
                    <tr>
                        <th>Jenis Lantai</th>
                        <td>{{ $lapangan->lantai }}</td>
                    </tr>
                    <tr>
                        <th>Harga / Jam</th>
                        <td>Rp {{ number_format($lapangan->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="{{ $lapangan->aktif ? 'text-success' : 'text-danger' }}">
                                <svg class="me-2" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="6" cy="6" r="6" fill="{{ $lapangan->aktif ? '#2BC155' : '#FF5E5E' }}"/>
                                </svg>{{ $lapangan->aktif ? 'Tersedia' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $lapangan->deskripsi ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
