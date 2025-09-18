<nav class="p-3">
    <div class="mb-4">
        <small class="text-muted">Navigasi halaman</small>
    </div>
    <div class="list-group">
        <a href="{{ route('rumah-sakit.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 border-0 rounded-3 px-3 py-2 mb-2 @if(request()->routeIs('rumah-sakit.*')) active @endif" @if(request()->routeIs('rumah-sakit.*')) aria-current="true" @endif>
            <i class="bi bi-hospital"></i>
            <span>Rumah Sakit</span>
        </a>

        <a href="{{ route('pasien.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 border-0 rounded-3 px-3 py-2 @if(request()->routeIs('pasien.*')) active @endif" @if(request()->routeIs('pasien.*')) aria-current="true" @endif>
            <i class="bi bi-people"></i>
            <span>Pasien</span>
        </a>
    </div>
</nav>
