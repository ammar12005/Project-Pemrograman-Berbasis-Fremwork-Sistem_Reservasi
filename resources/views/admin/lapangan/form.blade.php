
@extends('layout.admin')

@php
    $edit = isset($lapangan);
@endphp

@section('title', $edit ? 'Edit Lapangan' : 'Tambah Lapangan')
@section('page-title', $edit ? 'Edit Lapangan' : 'Tambah Lapangan')
@section('page-subtitle', 'Isi data lapangan badminton')

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-10">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Lapangan</h4>
            </div>

            <div class="card-body">
                <div class="basic-form">
                    <form action="{{ $edit ? route('admin.lapangan.update', $lapangan['id']) : route('admin.lapangan.store') }}"
                          method="POST" enctype="multipart/form-data">

                        @csrf
                        @if ($edit)
                            @method('PUT')
                        @endif

                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-3 col-form-label form-label">Nama Lapangan</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama" class="form-control"
                                       placeholder="Lapangan A"
                                       value="{{ old('nama', $lapangan['nama'] ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-3 col-form-label form-label">Jenis Lantai</label>
                            <div class="col-sm-9">
                                <select name="lantai" class="default-select form-control wide" required>
                                    @foreach (['Karpet Vinyl', 'Kayu', 'Semen'] as $j)
                                        <option value="{{ $j }}"
                                            @selected(old('lantai', $lapangan['lantai'] ?? '') === $j)>
                                            {{ $j }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-3 col-form-label form-label">Harga per Jam</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" class="form-control"
                                           min="0"
                                           value="{{ old('harga', $lapangan['harga'] ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label form-label">Deskripsi / Fasilitas</label>
                            <div class="col-sm-9">
                                <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $lapangan['deskripsi'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-3 col-form-label form-label">Gambar Lapangan</label>
                            <div class="col-sm-9">
                                @if ($edit && !empty($lapangan['gambar']))
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $lapangan['gambar']) }}"
                                             alt="{{ $lapangan['nama'] }}"
                                             style="width: 180px; height: 120px; object-fit: cover; border-radius: 8px;">
                                        <div class="text-muted mt-1">Gambar saat ini</div>
                                    </div>
                                @endif

                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <small class="text-muted">
                                    Format gambar JPG, JPEG, PNG. Maksimal 5 MB.
                                    Kosongkan jika tidak ingin mengganti gambar.
                                </small>
                            </div>
                        </div>

                        <fieldset class="mb-4">
                            <div class="row">
                                <label class="col-form-label col-sm-3 pt-0 form-label">Status</label>
                                <div class="col-sm-9">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio"
                                               name="aktif" id="aktif1" value="1"
                                               @checked((string) old('aktif', $lapangan['aktif'] ?? 1) === '1')>
                                        <label class="form-check-label" for="aktif1">
                                            Tersedia untuk dipesan
                                        </label>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio"
                                               name="aktif" id="aktif0" value="0"
                                               @checked((string) old('aktif', $lapangan['aktif'] ?? 1) === '0')>
                                        <label class="form-check-label" for="aktif0">
                                            Nonaktif / perbaikan
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <div class="row">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.lapangan.index') }}" class="btn btn-light">Batal</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
