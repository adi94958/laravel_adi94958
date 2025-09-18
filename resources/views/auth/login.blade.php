<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Rumah Sakit App</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 p-3 p-sm-4">
            <div class="text-center mb-3">
            
                <h1 class="fw-semibold fs-2 mb-1">Login</h1>
                <div class="text-muted small">Masuk ke Rumah Sakit App</div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="row g-3">
                @csrf
                <div class="col-12">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control rounded-3" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="text-center text-muted small mt-3">
                &copy; {{ date('Y') }} AdiSaputera. All rights reserved.
            </div>
            </div>

        </div>
        </div>
    </div>

    {{-- JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(function() {
        @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal masuk',
            html: `<ul class="text-start mb-0">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            </ul>`
        });
        @endif
    });
    </script>
</body>
</html>
