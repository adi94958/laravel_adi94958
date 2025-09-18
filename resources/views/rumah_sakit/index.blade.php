@extends('layouts.app')

@section('title', 'Data Rumah Sakit')

@section('content')
<div class="container-fluid py-3">

    {{-- Heading di luar card --}}
    <div class="mb-3">
        <h4 class="mb-1">Data Rumah Sakit</h4>
        <small class="text-muted">Kelola data rumah sakit</small>
    </div>

    {{-- Card: Tambah + Tabel --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">

        {{-- Tombol tambah di kanan --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary">
            <i class="bi bi-hospital me-1"></i> Tambah Rumah Sakit
            </a>
        </div>

        {{-- DataTable --}}
        <div class="table-responsive">
            <table id="rs-table" class="table table-hover align-middle mb-0 w-100">
            <thead class="table-light">
                <tr>
                <th>ID</th>
                <th>Nama Rumah Sakit</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
            </table>
        </div>
        </div>
    </div>
    </div>
    @endsection

    @push('scripts')
    <script>
    $(function () {
        const table = $('#rs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('rumah-sakit.datatable') }}',
        columns: [
            { data: 'id',                name: 'id' },
            { data: 'nama_rumah_sakit',  name: 'nama_rumah_sakit' },
            { data: 'alamat',            name: 'alamat' },
            { data: 'email',             name: 'email' },
            { data: 'telepon',           name: 'telepon' },
            { data: 'aksi',              name: 'aksi', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Semua']],
        dom: "<'row'<'col-12'tr>>" +
            "<'row'<'col-md-6 d-flex align-items-center'l><'col-md-6 d-flex justify-content-end'p>>",
        language: {
            emptyTable:     "Tidak ada data pada tabel",
            zeroRecords:    "Data yang dicari tidak ditemukan",
            info:           "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            infoEmpty:      "Menampilkan 0 sampai 0 dari 0 entri",
            infoFiltered:   "(disaring dari total _MAX_ entri)",
            lengthMenu:     "Tampilkan _MENU_ entri",
            loadingRecords: "Memuat...",
            processing:     "Memproses...",
            search:         "Cari:",
            paginate: {
            first:      "Pertama",
            last:       "Terakhir",
            next:       "Berikutnya",
            previous:   "Sebelumnya"
            },
            aria: {
            sortAscending:  ": aktifkan untuk mengurutkan kolom naik",
            sortDescending: ": aktifkan untuk mengurutkan kolom turun"
            }
        }
        });

        $(document).on('click', '.btn-delete-rs', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Jika dihapus, semua data pasien terkait juga akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
            title: 'Menghapus...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
            });

            $.ajax({
            url: '/rumah-sakit/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function () {
                Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data berhasil dihapus.',
                timer: 1200,
                showConfirmButton: false
                });
                table.ajax.reload(null, false);
            },
            error: function () {
                Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menghapus data.'
                });
            }
            });
        });
        });
    });
    </script>
@endpush
