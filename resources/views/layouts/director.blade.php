<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('icon/logo.png') }}">
    <title>{{ isset($title) ? $title : 'Dashboard' }} — MoneyPool</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('css/moneypool-theme.css') }}?v={{ file_exists(public_path('css/moneypool-theme.css')) ? filemtime(public_path('css/moneypool-theme.css')) : time() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('head_extra')
</head>
<body data-mp-theme="{{ $mpTheme ?? 'gojo-young' }}">
    <script>
    (function () {
        var validThemes = ['gojo-young', 'gojo','eren','cyber-red','cyber-green','zoro'];
        var initialTheme = document.body.getAttribute('data-mp-theme') || 'gojo-young';
        try {
            var saved = localStorage.getItem('mp_theme');
            if (saved && validThemes.indexOf(saved) !== -1) {
                initialTheme = saved;
            }
        } catch (e) {}
        if (validThemes.indexOf(initialTheme) === -1) {
            initialTheme = 'gojo-young';
        }
        document.documentElement.setAttribute('data-mp-theme', initialTheme);
        document.body.setAttribute('data-mp-theme', initialTheme);
    })();
    </script>

    @php
        $activeBottomNav = isset($activeNav) ? (string) $activeNav : '';
        $isAuthPage = (isset($isAuth) && $isAuth) || request()->routeIs('login');
    @endphp

    <div class="mp-page {{ $isAuthPage ? 'mp-page--auth' : '' }} @yield('page_class')">
        @yield('content')
    </div>

    @includeIf('partials.theme-switcher')

    @unless ($isAuthPage)
        <nav class="mp-bottom-nav" aria-label="Bottom Navigation">
            <div class="mp-bottom-inner">
                <a href="{{ route('dashboard') }}" class="mp-nav-link {{ $activeBottomNav === 'home' ? 'is-active' : '' }}">
                    <i class="fa fa-home"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('account-mutation.quick') }}" class="mp-nav-link {{ $activeBottomNav === 'pin' ? 'is-active' : '' }}">
                    <i class="fa fa-bolt"></i>
                    <span>Quick</span>
                </a>

                <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="mp-nav-link">
                        <i class="fa fa-sign-out"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    @endunless

    <script>
    window.mpShared = {
        escapeHtml: function (val) {
            if (val === null || val === undefined) return '';
            return String(val)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        },
        formatRp: function (num) {
            const n = Number(num) || 0;
            return 'Rp' + n.toLocaleString('id-ID');
        },
        digitsOnly: function (val) {
            return String(val || '').replace(/\D/g, '');
        },
        formatDotThousands: function (val) {
            const raw = window.mpShared.digitsOnly(val);
            if (!raw) return '';
            const num = parseInt(raw, 10) || 0;
            if (num === 0 && raw === '0') return '';
            return num.toLocaleString('id-ID');
        },
        warn: function (message, title = 'Perhatian') {
            if (typeof Swal !== 'undefined') {
                return Swal.fire({
                    title: title,
                    text: message,
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d97706'
                });
            }
            window.alert(message);
            return Promise.resolve({ isConfirmed: true });
        }
    };

    (function ($) {
        $('#logoutForm').on('submit', async function (e) {
            e.preventDefault();
            const form = this;
            if (typeof Swal !== 'undefined') {
                const res = await Swal.fire({
                    title: 'Logout?',
                    text: 'Yakin ingin keluar dari aplikasi?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#94a3b8'
                });
                if (res.isConfirmed) {
                    form.submit();
                }
                return;
            }
            if (window.confirm('Yakin ingin keluar dari aplikasi?')) {
                form.submit();
            }
        });
    })(jQuery);
    </script>
    @yield('script')
</body>
</html>