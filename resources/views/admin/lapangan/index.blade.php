
@extends('layout.admin')
@section('title', 'Data Lapangan')
@section('page-title', 'Data Lapangan')
@section('page-subtitle', 'Kelola lapangan badminton')

@section('content')
<div class="d-sm-flex mb-lg-4 mb-2 align-items-center">
    <h4 class="mb-2 me-auto">Daftar Lapangan</h4>
    <a href="{{ route('admin.lapangan.create') }}" class="btn btn-primary btn-rounded mb-2">
        <i class="las la-plus scale5 me-2"></i>Tambah Lapangan
    </a>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive rounded card-table">
            <table class="table border-no order-table mb-4 table-responsive-lg">
                <thead class="thead-white">
                    <tr>
                        <th>#</th>
                        <th>gambar</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis Lantai</th>
                        <th>Harga / Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($lapangan as $l)
                    <tr class="alert alert-dismissible border-0">
                        <td>{{ $loop->iteration }}</td>

                        {{-- Foto Lapangan --}}
                        <td>
                            @if (!empty($l['gambar']))
                                <img
                                    src="{{ asset('storage/' . $l['gambar']) }}"
                                    alt="{{ $l['nama'] }}"
                                    width="80"
                                    height="60"
                                    style="object-fit: cover; border-radius: 8px;"
                                >
                            @else
                                <span class="text-muted">Belum ada gambar</span>
                            @endif
                        </td>

                        {{-- Nama Lapangan --}}
                        <td>
                            <strong>{{ $l['nama'] }}</strong>
                        </td>

                        {{-- Jenis Lantai --}}
                        <td>{{ $l['lantai'] }}</td>

                        {{-- Harga --}}
                        <td>
                            Rp {{ number_format($l['harga'], 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="{{ $l['aktif'] ? 'text-success' : 'text-danger' }}">
                                <svg class="me-2"
                                     width="12"
                                     height="12"
                                     viewBox="0 0 12 12"
                                     fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <circle
                                        cx="6"
                                        cy="6"
                                        r="6"
                                        fill="{{ $l['aktif'] ? '#2BC155' : '#FF5E5E' }}"
                                    />
                                </svg>
                                {{ $l['aktif'] ? 'Tersedia' : 'Nonaktif' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="text-end">
                            <a href="{{ route('admin.lapangan.show', $l['id']) }}"
                               class="btn btn-info btn-xs shadow sharp me-1"
                               title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.lapangan.edit', $l['id']) }}"
                               class="btn btn-warning btn-xs shadow sharp me-1"
                               title="Edit">
                                <i class="fa fa-pencil"></i>
                            </a>

                            <button type="button"
                                    class="btn btn-danger btn-xs shadow sharp btn-hapus-lapangan"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusLapangan"
                                    data-action="{{ route('admin.lapangan.destroy', $l['id']) }}"
                                    data-nama="{{ $l['nama'] }}"
                                    title="Hapus">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data lapangan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade"
     id="modalHapusLapangan"
     tabindex="-1"
     aria-labelledby="modalHapusLapanganLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalHapusLapanganLabel">
                    Konfirmasi Hapus
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body">
                <p class="mb-0">
                    Apakah Anda yakin untuk menghapus
                    <strong id="namaLapanganHapus">lapangan ini</strong>?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="formHapusLapangan" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function ($) {
    $('#modalHapusLapangan').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const action = button.data('action');
        const nama = button.data('nama');

        $('#formHapusLapangan').attr('action', action);

        $('#namaLapanganHapus').text(
            nama ? '"' + nama + '"' : 'lapangan ini'
        );
    });
})(jQuery);
</script>
@endpush
