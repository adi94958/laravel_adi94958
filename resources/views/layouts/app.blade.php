<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Rumah Sakit App')</title>

    {{-- CSS Global --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    @stack('styles')
</head>
<body class="bg-light">

    {{-- HEADER (Topbar) --}}
    @include('layouts.partials.header')

    {{-- LAYOUT UTAMA: tampil di semua ukuran layar --}}
    <div class="container-fluid px-0">
        <div class="row g-0" style="height: calc(100vh - 68px);">
        {{-- Sidebar: hanya tampil >= lg --}}
        <aside class="d-none d-lg-block col-lg-3 col-xl-2 border-end bg-white position-sticky top-0 h-100 overflow-hidden">
            @include('layouts.partials.sidebar')
        </aside>

        {{-- Konten: full width di mobile, grid di desktop --}}
        <main class="col-12 col-lg-9 col-xl-10 h-100 overflow-auto">
            <div class="container-fluid py-3">
            @yield('content')
        
            </div>
        </main>
        </div>
    </div>

    {{-- MOBILE: offcanvas sidebar (dibuka via tombol di header) --}}
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarOffcanvas">
        <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
        @include('layouts.partials.sidebar')
        </div>
    </div>

    {{-- JS Global --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
    @if (session('success'))
        Swal.fire({
        icon: 'success',
        title: 'Berhasil Login',
        text: @json(session('success')),
        timer: 1500,
        showConfirmButton: false
        });
    @endif

    @if (session('error'))
        Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: @json(session('error'))
        });
    @endif
    });
    </script>
    @stack('scripts')
</body>
</html>
