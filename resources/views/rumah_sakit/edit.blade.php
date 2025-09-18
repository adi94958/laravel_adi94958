@extends('layouts.app')

@section('title', 'Edit Rumah Sakit')

@section('content')
<div class="container-fluid py-3">

    {{-- Heading di luar card --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 gap-2">
        <div>
            <h4 class="mb-1">Edit Rumah Sakit</h4>
            <small class="text-muted">Perbarui informasi rumah sakit</small>
        </div>
        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Card berisi form --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <form method="POST"
                    action="{{ route('rumah-sakit.update', $rumahSakit->id) }}"
                    class="row g-3"
                    data-confirm
                    data-confirm-title="Simpan perubahan?"
                    data-confirm-text="Data rumah sakit akan diperbarui."
                    data-confirm-ok="Ya, update">

                @csrf
                @method('PUT')

                <div class="col-12 col-md-6">
                    <label for="nama_rumah_sakit" class="form-label">Nama Rumah Sakit</label>
                    <input type="text" class="form-control" id="nama_rumah_sakit" name="nama_rumah_sakit" value="{{ old('nama_rumah_sakit', $rumahSakit->nama_rumah_sakit) }}" required autofocus>
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $rumahSakit->email) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon', $rumahSakit->telepon) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $rumahSakit->alamat) }}" required>
                </div>

                <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('rumah-sakit.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
                </div>
            </form>
        </div>
    </div>

    </div>
    @endsection

    @push('scripts')
    <script>
    $(function () {
        @if ($errors->any())
            Swal.fire({
            icon: 'error',
            title: 'Validasi gagal',
            html: `<ul class="text-start mb-0">
                @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
                @endforeach
            </ul>`
            });
        @endif

        $('form[data-confirm]').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const title = $(form).data('confirm-title') || 'Simpan data?';
            const text  = $(form).data('confirm-text')  || 'Pastikan data sudah benar.';
            const ok    = $(form).data('confirm-ok')    || 'Ya, simpan';

            Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: ok,
            cancelButtonText: 'Batal',
            reverseButtons: true
            }).then((res) => {
            if (!res.isConfirmed) return;
            Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            form.submit();
            });
        });
    });
    </script>
@endpush
