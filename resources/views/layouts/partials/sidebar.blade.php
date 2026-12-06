<aside id="left-sidebar" class="left-sidebar">
    <div class="d-flex align-items-center justify-content-between px-2 pb-3 mb-3 border-bottom" style="border-color: #f1f5f9 !important;">
        <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center">
            <span class="brand-badge-icon mr-2">
                <i class="fa fa-pie-chart"></i>
            </span>
            <span>MoneyPool</span>
        </a>
    </div>

    <div class="px-1 pb-3">
        <div class="input-group input-group-sm">
            <div class="input-group-prepend">
                <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;">
                    <i class="fa fa-search text-muted"></i>
                </span>
            </div>
            <input type="text" id="search-menu" class="form-control bg-light border-0" style="border-radius: 0 12px 12px 0;" placeholder="Search menu..." autocomplete="off">
        </div>
    </div>

    <div class="menu-heading">Menu</div>

    <nav class="menu-list">
        <ul id="nav-menu-list" class="list-unstyled m-0">
            {{-- 1. Overview --}}
            <li data-search="dashboard home overview">
                <a href="{{ route('dashboard') }}" class="menu-link d-flex align-items-center mb-1 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa fa-th-large fa-fw mr-2"></i>
                    <span>Overview</span>
                </a>
            </li>

            {{-- 2. Tambah Cepat --}}
            <li data-search="tambah cepat input transaksi">
                <a href="{{ route('account-mutation.index') }}" class="d-flex align-items-center mb-1 {{ request()->routeIs('account-mutation.*') ? 'active' : '' }}" class="menu-link d-flex align-items-center mb-1">
                    <i class="fa fa-plus-circle fa-fw mr-2"></i>
                    <span>Tambah Cepat</span>
                </a>
            </li>
            
            {{-- <li data-search="riwayat daftar transaksi mutasi account mutation">
                <a href="{{ route('account-mutation.index') }}" class="d-flex align-items-center mb-1 {{ request()->routeIs('account-mutation.*') ? 'active' : '' }}">
                    <i class="fa fa-circle-o fa-fw mr-2"></i>
                    <span>Transaksi</span>
                </a>
            </li>             --}}

            {{-- 3. Keuangan (group) — COA masuk di sini --}}
            <li class="has-sub open mt-2" data-search="keuangan pools akun kategori transaksi coa chart of accounts">
                <a href="#" class="menu-link d-flex align-items-center justify-content-between mb-1">
                    <span>
                        <i class="fa fa-folder-open-o fa-fw mr-2"></i>
                        <span>Keuangan</span>
                    </span>
                    <i class="fa fa-chevron-down caret"></i>
                </a>
                <ul class="sub-menu list-unstyled pl-3 mt-1">
                    <li data-search="pools dana darurat buy home target">
                        <a href="#pools" class="sub-link d-flex align-items-center mb-1">
                            <i class="fa fa-circle-o fa-fw mr-2"></i>
                            <span>Pools</span>
                        </a>
                    </li>
                    <li data-search="akun kas bank ewallet">
                        <a href="#accounts" class="sub-link d-flex align-items-center mb-1">
                            <i class="fa fa-circle-o fa-fw mr-2"></i>
                            <span>Akun / Kas</span>
                        </a>
                    </li>
                    <li data-search="kategori pemasukan pengeluaran">
                        <a href="#categories" class="sub-link d-flex align-items-center mb-1">
                            <i class="fa fa-circle-o fa-fw mr-2"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                    <li data-search="riwayat daftar transaksi mutasi">
                        <a href="#transactions" class="sub-link d-flex align-items-center mb-1">
                            <i class="fa fa-circle-o fa-fw mr-2"></i>
                            <span>Transaksi</span>
                        </a>
                    </li>
                    <li data-search="general ledger buku besar jurnal laporan">
                        <a href="{{ route('general-ledger.index') }}" class="d-flex align-items-center mb-1 {{ request()->routeIs('general-ledger.*') ? 'active' : '' }}"  class="sub-link d-flex align-items-center mb-1">
                            <i class="fa fa-file-text-o fa-fw mr-2"></i>
                            <span>General Ledger</span>
                        </a>
                    </li>                    
                    <li data-search="coa chart of accounts akun kode">
                        <a href="{{ route('coa.index') }}" class="sub-link d-flex align-items-center mb-1 {{ request()->routeIs('coa.*') ? 'active' : '' }}">
                            <i class="fa fa-book fa-fw mr-2"></i>
                            <span>COA</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- 4. Setting (group) --}}
            <li class="has-sub open mt-2" data-search="akun profil password pengaturan">
                <a href="#" class="menu-link d-flex align-items-center justify-content-between mb-1">
                    <span>
                        <i class="fa fa-cog fa-fw mr-2"></i>
                        <span>Setting</span>
                    </span>
                    <i class="fa fa-chevron-down caret"></i>
                </a>
                <ul class="sub-menu list-unstyled pl-3 mt-1">
                    <li data-search="profil akun password">
                        <a href="{{ route('profile.edit') }}" class="sub-link d-flex align-items-center mb-1 {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                            <i class="fa fa-user-o fa-fw mr-2"></i>
                            <span>Profil &amp; Password</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div class="sidebar-info-box mt-3">
        <div class="font-weight-bold small mb-1" style="color: #1e293b;">Grup Aktif: house1</div>
        <div class="small text-muted mb-2">Anggota: Lodi &amp; Reggie</div>
        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-soft-yellow btn-block">
            Akun Saya
        </a>
    </div>
</aside>