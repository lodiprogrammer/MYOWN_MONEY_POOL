<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — Money Pool</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icon/logo.png') }}">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('css/app-layout.css') }}?v={{ time() }}">
    @yield('link')
    @yield('style')
</head>
<body>
    <div class="app-shell">
        @include('layouts.partials.sidebar')

        <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

        <div class="main-panel">
            @include('layouts.partials.topbar')

            <main class="content-area px-3 px-md-4 py-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="page-title mb-1">{{ $title ?? 'Dashboard' }}</h4>
                        @if (!empty($breadcrumbs) && is_array($breadcrumbs))
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent p-0 mb-0 small">
                                    @foreach ($breadcrumbs as $url => $label)
                                        @if ($loop->last || is_int($url))
                                            <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                                        @else
                                            <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                                        @endif
                                    @endforeach
                                </ol>
                            </nav>
                        @endif
                    </div>
                </div>

                @yield('content')
            </main>

            @include('layouts.partials.footer')
        </div>

        <aside class="right-rail p-3">
            <div class="soft-card soft-card-body mb-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="font-weight-bold small" style="color: #1e293b;">Anggota house1</span>
                    <span class="badge badge-pill px-2 py-1" style="background:#e0f2fe; color:#0284c7;">2 orang</span>
                </div>
                <div class="d-flex align-items-center justify-content-between p-2 mb-2" style="background:#fafaf9; border-radius:12px;">
                    <span class="small font-weight-semibold"><i class="fa fa-circle text-success mr-2" style="font-size:0.6rem;"></i>Lodi</span>
                    <span class="badge badge-pill" style="background:#ffedd5; color:#d97706;">owner</span>
                </div>
                <div class="d-flex align-items-center justify-content-between p-2" style="background:#fafaf9; border-radius:12px;">
                    <span class="small font-weight-semibold"><i class="fa fa-circle text-success mr-2" style="font-size:0.6rem;"></i>Reggie</span>
                    <span class="badge badge-pill" style="background:#e0f2fe; color:#0284c7;">member</span>
                </div>
            </div>

            <div class="soft-card soft-card-body">
                <div class="font-weight-bold small mb-1" style="color: #1e293b;">Target Pool Utama</div>
                <div class="small text-muted mb-3">Dana Darurat &amp; Buy Home</div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Dana Darurat</span>
                        <span class="text-muted">Rp12.000.000</span>
                    </div>
                    <div class="progress" style="height: 7px; border-radius: 99px; background:#fef3c7;">
                        <div class="progress-bar" style="width: 0%; background:#f59e0b; border-radius:99px;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Buy Home</span>
                        <span class="text-muted">Rp10.000.000</span>
                    </div>
                    <div class="progress" style="height: 7px; border-radius: 99px; background:#e0f2fe;">
                        <div class="progress-bar" style="width: 0%; background:#0284c7; border-radius:99px;"></div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- jQuery penuh (bukan slim) — wajib untuk $.ajax / DataTables --}}
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" integrity="sha384-xrRywqdh3PHs8keKZN+8zzc5TX0GRTLCcmivcbNJWm2rs5C8PRhcEn3czEjhAO9o" crossorigin="anonymous"></script>

    <script>
        (function () {
            const body = document.body;
            const toggleBtn = document.getElementById('menu-toggle');
            const backdrop = document.getElementById('sidebar-backdrop');
            const searchInput = document.getElementById('search-menu');
            const menuItems = document.querySelectorAll('#nav-menu-list li[data-search]');

            function toggleSidebar() {
                if (window.innerWidth <= 991.98) {
                    body.classList.toggle('mobile-sidebar-active');
                } else {
                    body.classList.toggle('sidebar-collapsed');
                }
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (backdrop) backdrop.addEventListener('click', () => body.classList.remove('mobile-sidebar-active'));

            document.querySelectorAll('.has-sub > .menu-link').forEach((btn) => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('open');
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    menuItems.forEach((li) => {
                        const text = li.getAttribute('data-search') || '';
                        li.style.display = text.includes(q) ? '' : 'none';
                    });
                });
            }

            const themePicker = document.getElementById('themeColorPicker');
            const textPicker = document.getElementById('textColorPicker');
            const activePill = document.querySelector('.menu-link.active');

            const savedTheme = localStorage.getItem('moneypool_soft_accent') || '#ffedd5';
            const savedText = localStorage.getItem('moneypool_soft_text') || '#1e293b';

            function applySoftTheme(pillBg, fg) {
                if (activePill) {
                    activePill.style.backgroundColor = pillBg;
                }
                document.body.style.color = fg;
                document.querySelectorAll('.page-title, .brand-link').forEach((el) => {
                    el.style.color = fg;
                });
            }

            applySoftTheme(savedTheme, savedText);

            if (themePicker) {
                themePicker.value = savedTheme;
                themePicker.addEventListener('input', function () {
                    localStorage.setItem('moneypool_soft_accent', this.value);
                    applySoftTheme(this.value, localStorage.getItem('moneypool_soft_text') || '#1e293b');
                });
            }

            if (textPicker) {
                textPicker.value = savedText;
                textPicker.addEventListener('input', function () {
                    localStorage.setItem('moneypool_soft_text', this.value);
                    applySoftTheme(localStorage.getItem('moneypool_soft_accent') || '#ffedd5', this.value);
                });
            }

            function stripThousands(val) {
        if (val === null || val === undefined) return '';
        return String(val).replace(/[^\d-]/g, '');
    }

    function formatDots(val) {
        const clean = stripThousands(val);
        if (!clean || clean === '-') return clean;
        const neg = clean.startsWith('-');
        const digits = neg ? clean.slice(1) : clean;
        if (!digits) return neg ? '-' : '';
        const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return neg ? '-' + formatted : formatted;
    }

    window.MoneyInput = {
        toInt: function (val) {
            const n = parseInt(stripThousands(val), 10);
            return Number.isNaN(n) ? 0 : n;
        },
        format: formatDots,
        initElement: function (el) {
            if (!el || el.dataset.moneyBound === '1') return;
            el.dataset.moneyBound = '1';
            el.setAttribute('inputmode', 'numeric');
            el.setAttribute('autocomplete', 'off');

            if (el.value !== '') {
                el.value = formatDots(el.value);
            }

            el.addEventListener('input', function () {
                const start = this.selectionStart || 0;
                const oldLen = this.value.length;
                const formatted = formatDots(this.value);
                this.value = formatted;
                const newLen = formatted.length;
                const nextPos = Math.max(0, start + (newLen - oldLen));
                try {
                    this.setSelectionRange(nextPos, nextPos);
                } catch (e) {}
            });

            el.addEventListener('blur', function () {
                if (this.value.trim() === '' || this.value === '-') {
                    this.value = '0';
                } else {
                    this.value = formatDots(this.value);
                }
            });
        },
        scan: function (root) {
            const scope = root || document;
            scope.querySelectorAll('input.money-input').forEach(function (el) {
                window.MoneyInput.initElement(el);
            });
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        window.MoneyInput.scan(document);

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            const inputs = form.querySelectorAll('input.money-input');
            if (!inputs.length) return;

            const backups = [];
            inputs.forEach(function (el) {
                backups.push({ el: el, formatted: el.value });
                el.value = String(window.MoneyInput.toInt(el.value));
            });

            setTimeout(function () {
                if (e.defaultPrevented) {
                    backups.forEach(function (b) {
                        b.el.value = b.formatted;
                    });
                }
            }, 0);
        }, true);
    });
        })();
        
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.soft-progress-bar.animate-on-load').forEach(function (bar) {
        const target = bar.getAttribute('data-target-width');
        if (!target) return;

        // Mulai dari 0
        bar.style.width = '0%';

        // Isi ke target setelah delay kecil
        setTimeout(function () {
            bar.style.width = target;
        }, 120);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        window.swAlert = function (optionsOrTitle, text, icon) {
            if (typeof Swal === 'undefined') {
                const msg = typeof optionsOrTitle === 'object'
                    ? (optionsOrTitle.text || optionsOrTitle.title || '')
                    : (text || optionsOrTitle || '');
                window.alert(msg);
                return Promise.resolve({ isConfirmed: true });
            }

            if (typeof optionsOrTitle === 'object') {
                return Swal.fire(Object.assign({
                    confirmButtonColor: '#0284c7',
                    cancelButtonColor: '#94a3b8'
                }, optionsOrTitle));
            }

            return Swal.fire({
                title: optionsOrTitle || 'Informasi',
                text: text || '',
                icon: icon || 'info',
                confirmButtonColor: '#0284c7'
            });
        };

        window.swConfirm = function (optionsOrTitle, text, confirmText) {
            if (typeof Swal === 'undefined') {
                const msg = typeof optionsOrTitle === 'object'
                    ? (optionsOrTitle.text || optionsOrTitle.title || 'Yakin?')
                    : (text || optionsOrTitle || 'Yakin?');
                return Promise.resolve({ isConfirmed: window.confirm(msg) });
            }

            if (typeof optionsOrTitle === 'object') {
                return Swal.fire(Object.assign({
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#94a3b8'
                }, optionsOrTitle));
            }

            return Swal.fire({
                title: optionsOrTitle || 'Konfirmasi',
                text: text || '',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmText || 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#94a3b8'
            });
        };
    })();
</script>

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.swAlert('Berhasil', @json(session('success')), 'success');
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.swAlert('Gagal', @json(session('error')), 'error');
        });
    </script>
@endif

@if (session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.swAlert('Perhatian', @json(session('warning')), 'warning');
        });
    </script>
@endif

    @yield('script')
</body>
</html>