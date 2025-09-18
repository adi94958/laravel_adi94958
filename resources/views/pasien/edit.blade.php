@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')
<div class="container-fluid py-3">

    {{-- Heading di luar card --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 gap-2">
        <div>
            <h4 class="mb-1">Edit Pasien</h4>
            <small class="text-muted">Perbarui informasi pasien</small>
        </div>
        <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Card berisi form --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <form method="POST"
                    action="{{ route('pasien.update', $pasien->id) }}"
                    class="row g-3"
                    data-confirm
                    data-confirm-title="Simpan perubahan?"
                    data-confirm-text="Data pasien akan diperbarui."
                    data-confirm-ok="Ya, update">
                @csrf
                @method('PUT')

                <div class="col-12 col-md-6">
                    <label for="nama_pasien" class="form-label">Nama Pasien</label>
                    <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien', $pasien->nama_pasien) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="no_telpon" class="form-label">No Telepon</label>
                    <input type="text" class="form-control" id="no_telpon" name="no_telpon" value="{{ old('no_telpon', $pasien->no_telpon) }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="rumah_sakit_id" class="form-label">Rumah Sakit</label>
                    <select class="form-select" id="rumah_sakit_id" name="rumah_sakit_id" required>
                        <option value="">Pilih Rumah Sakit</option>
                        @foreach ($rumahSakits as $rs)
                        <option value="{{ $rs->id }}" @selected(old('rumah_sakit_id', $pasien->rumah_sakit_id) == $rs->id)>
                            {{ $rs->nama_rumah_sakit }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $pasien->alamat) }}" required>
                </div>

                <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">Batal</a>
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
        const form  = this;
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
