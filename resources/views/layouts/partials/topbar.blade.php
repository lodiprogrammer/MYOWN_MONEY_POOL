<header class="topbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <button type="button" id="menu-toggle" class="btn btn-light border btn-sm mr-3" style="border-radius: 10px;" aria-label="Toggle Menu">
            <i class="fa fa-bars"></i>
        </button>
        <div>
            <div class="font-weight-bold" style="color: #1e293b;">Halo, {{ auth()->user()->name }}</div>
            <div class="page-subtitle">Grup keuangan: <strong>house1</strong></div>
        </div>
    </div>

    <div class="d-flex align-items-center">
        <div class="dropdown mr-2">
            <button class="btn btn-light border btn-sm dropdown-toggle" style="border-radius: 10px;" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-paint-brush mr-1 text-warning"></i>Theme
            </button>
            <div class="dropdown-menu dropdown-menu-right p-3 shadow-sm border-0" style="min-width: 220px; border-radius: 16px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label for="themeColorPicker" class="mb-0 small text-muted">Aksen Pill</label>
                    <input type="color" id="themeColorPicker" class="form-control form-control-sm p-0 border-0 bg-transparent" style="width: 34px; height: 26px;">
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <label for="textColorPicker" class="mb-0 small text-muted">Teks Utama</label>
                    <input type="color" id="textColorPicker" class="form-control form-control-sm p-0 border-0 bg-transparent" style="width: 34px; height: 26px;">
                </div>
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center" style="border-radius: 12px;" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-2 font-weight-bold" style="width: 24px; height: 24px; background: #e0f2fe; color: #0284c7; font-size: 0.75rem;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>
                <span>{{ auth()->user()->name }}</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" style="border-radius: 16px;">
                <a class="dropdown-item small py-2" href="{{ route('profile.edit') }}">
                    <i class="fa fa-key mr-2 text-muted"></i>Profil &amp; Password
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item small py-2 text-danger">
                        <i class="fa fa-sign-out mr-2"></i>Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>