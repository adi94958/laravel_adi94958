@php
    $user = Auth::user();
    $name = $user->name ?? 'User';
    $initial = strtoupper(mb_substr($name,0,1));
@endphp

<nav class="navbar bg-white border-bottom sticky-top" style="height: var(--nav-h)">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                <i class="bi bi-list"></i>
            </button>
            <span class="navbar-brand mb-0 h6 fw-semibold">Admin Panel</span>
        </div>

        <div class="d-flex align-items-center">
        @auth
            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="d-none d-sm-inline text-muted">Hi,</span>
                    <span class="fw-semibold d-none d-sm-inline">{{ $name }}</span>
                    <span class="rounded-circle bg-dark text-white d-inline-flex justify-content-center align-items-center" style="width:32px; height:32px; font-size:.9rem;">
                        {{ $initial }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>  
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item js-logout">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
        </div>
    </div>
</nav>

@push('scripts')
<script>
$(function() {
  $(document).on('click', '.js-logout', function (e) {
    e.preventDefault();
    const $form = $(this).closest('form');

    Swal.fire({
      title: 'Keluar dari akun?',
      text: 'Anda akan diarahkan ke halaman login.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, logout',
      cancelButtonText: 'Batal',
      reverseButtons: true
    }).then((res) => {
      if (!res.isConfirmed) return;
      Swal.fire({ title: 'Logout...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
      $form.trigger('submit');
    });
  });
});
</script>
@endpush
