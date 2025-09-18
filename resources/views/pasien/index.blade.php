@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="container-fluid py-3">
    {{-- Heading di luar card --}}
    <div class="mb-3">
        <h4 class="mb-1">Data Pasien</h4>
        <small class="text-muted">Kelola data pasien berdasarkan rumah sakit</small>
    </div>

    {{-- Card: Filter + Tambah + Tabel --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">

        {{-- Baris kontrol: filter & tombol di kanan --}}
        <div class="row g-2 justify-content-end align-items-end mb-3">
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <label for="filter_rumah_sakit" class="form-label mb-1">Filter Rumah Sakit</label>
                <select id="filter_rumah_sakit" class="form-select">
                    <option value="">Semua Rumah Sakit</option>
                    @foreach ($rumahSakits as $rs)
                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label d-block mb-1 invisible">Aksi</label>
                <a href="{{ route('pasien.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i> Tambah Pasien
                </a>
            </div>
        </div>

        {{-- Tabel (DataTables) --}}
        <div class="table-responsive">
            <table id="pasien-table" class="table table-hover align-middle mb-0 w-100">
            <thead class="table-light">
                <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No Telepon</th>
                <th>Rumah Sakit</th>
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
    const table = $('#pasien-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
        url: '{{ route('pasien.datatable') }}',
        data: function (d) {
            d.rumah_sakit_id = $('#filter_rumah_sakit').val();
        }
        },
        columns: [
            { data: 'id',            name: 'id' },
            { data: 'nama_pasien',   name: 'nama_pasien' },
            { data: 'alamat',        name: 'alamat' },
            { data: 'no_telpon',     name: 'no_telpon' },
            { data: 'rumah_sakit',   name: 'rumah_sakit', orderable: false, searchable: false },
            { data: 'aksi',          name: 'aksi', orderable: false, searchable: false, className: 'text-end' }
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

    $('#filter_rumah_sakit').on('change', function () { table.ajax.reload(); });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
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
            url: '/pasien/' + id,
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
