<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title : 'Dashboard' }} — MoneyPool</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('head_extra')

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #f5f5f4;
            color: #1e293b;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-tap-highlight-color: transparent;
            overflow-x: hidden;
        }

        .mp-page {
            min-height: 100vh;
            padding-bottom: 92px;
        }

        .mp-page--auth {
            padding-bottom: 32px;
        }

        .mp-hero {
            background: linear-gradient(115deg, #fffbeb 0%, #fef3c7 52%, #fde68a 100%);
            border-bottom: 1px solid #e7e5e4;
            padding: 16px 18px 18px;
        }

        .mp-hero--dashboard {
            padding: 20px 18px 22px;
        }

        .mp-hero-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 0;
        }

        .mp-hero-inner--narrow {
            max-width: 760px;
        }

        .mp-hero-inner--auth {
            max-width: 440px;
        }

        .mp-hero-inner--top {
            align-items: flex-start;
        }

        .mp-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1e293b;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            min-width: 0;
        }

        .mp-back-link span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mp-back-link:hover {
            color: #b45309;
        }

        .mp-badge-group {
            background: #d1fae5;
            color: #065f46;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .mp-badge-group--hero {
            margin-top: 22px;
        }

        .mp-quick-pill {
            background: #d1fae5;
            color: #065f46;
            font-size: 12px;
            font-weight: 800;
            padding: 7px 12px;
            border-radius: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .mp-logo-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #fcd34d;
            color: #b45309;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(180, 83, 9, 0.12);
        }

        .mp-greeting {
            margin: 10px 0 0;
            font-size: 16px;
            line-height: 1.4;
            color: #1e293b;
            font-weight: 400;
        }

        .mp-greeting strong {
            font-weight: 700;
            color: #0f172a;
        }

        .mp-main {
            max-width: 1120px;
            margin: 14px auto 0;
            padding: 0 16px;
            width: 100%;
        }

        .mp-main--narrow {
            max-width: 760px;
        }

        .mp-main--auth {
            max-width: 440px;
            margin: 18px auto 0;
        }

        .mp-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 18px 16px;
            margin-bottom: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }

        .mp-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            min-width: 0;
        }

        .mp-card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.3;
        }

        .mp-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            min-width: 0;
        }

        @media (max-width: 479px) {
            .mp-grid-2--stack-xs {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }

        .mp-group {
            margin-bottom: 14px;
            min-width: 0;
        }

        .mp-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            line-height: 1.35;
        }

        /* Minimal 16px di mobile biar Safari iPhone 12 tidak auto-zoom */
        .mp-input,
        .mp-control {
            display: block;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 16px;
            line-height: 1.4;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        input[type="date"].mp-input {
            -webkit-appearance: none;
            appearance: none;
            min-height: 46px;
        }

        textarea.mp-input {
            resize: vertical;
            min-height: 68px;
        }

        .mp-control {
            display: inline-block;
            width: auto;
            border-color: #d97706;
            border-radius: 10px;
            padding: 6px 8px;
            line-height: 1.25;
        }

        @media (min-width: 768px) {
            .mp-control {
                font-size: 13px;
                padding: 5px 9px;
            }
        }

        .mp-input:focus,
        .mp-control:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14);
        }

        .mp-input[readonly] {
            background: #fafaf9;
            color: #1e293b;
        }

        .mp-input.is-invalid-field {
            border-color: #dc2626 !important;
            background: #fef2f2 !important;
        }

        .mp-btn {
            border: 0;
            border-radius: 16px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease;
        }

        .mp-btn:active {
            transform: scale(0.94);
        }

        .mp-btn-amber {
            background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(217, 119, 6, 0.22);
        }

        .mp-btn-soft-amber {
            background: #fef08a;
            color: #713f12;
        }

        .mp-btn-sage {
            background: #d1fae5;
            color: #065f46;
        }

        .mp-btn-white {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e7e5e4;
        }

        .mp-btn-outline-amber {
            border: 1px solid #d97706;
            background: #fffbeb;
            color: #92400e;
            border-radius: 12px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .mp-btn-submit {
            width: 100%;
            border: 0;
            border-radius: 18px;
            padding: 14px 18px;
            font-size: 16px;
            font-weight: 700;
            background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(217, 119, 6, 0.25);
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .mp-btn-submit:active {
            transform: scale(0.98);
        }

        .mp-alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .mp-alert-status {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 14px;
            border-radius: 14px;
            margin-bottom: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        /* Bottom Sheet & Modal */
        .mp-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1060;
            display: none;
        }

        .mp-backdrop.is-open {
            display: block;
        }

        .mp-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px 24px 0 0;
            padding: 14px 18px 28px;
            z-index: 1070;
            transform: translateY(100%);
            transition: transform 0.25s ease;
            max-height: 82vh;
            overflow-y: auto;
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.16);
        }

        .mp-sheet.is-open {
            transform: translateY(0);
        }

        .mp-sheet-handle {
            width: 40px;
            height: 4px;
            border-radius: 999px;
            background: #d6d3d1;
            margin: 0 auto 12px;
        }

        /* Bottom Navigation: Home, PIN, Logout */
        .mp-bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1050;
            background: #ffffff;
            border-top: 1px solid #e7e5e4;
            box-shadow: 0 -6px 20px rgba(15, 23, 42, 0.06);
            padding: 8px 16px calc(8px + env(safe-area-inset-bottom, 0px));
        }

        .mp-bottom-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .mp-nav-link {
            background: transparent;
            border: 0;
            padding: 4px 16px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .mp-nav-link.is-active,
        .mp-nav-link:hover {
            color: #b45309;
        }

        .mp-nav-link i {
            font-size: 18px;
        }
    </style>
    @yield('style')
</head>
<body>
    @php
        $activeBottomNav = isset($activeNav) ? (string) $activeNav : '';
        $isAuthPage = (isset($isAuth) && $isAuth) || request()->routeIs('login');
    @endphp

    <div class="mp-page {{ $isAuthPage ? 'mp-page--auth' : '' }}">
        @yield('content')
    </div>

    @unless ($isAuthPage)
        <nav class="mp-bottom-nav" aria-label="Bottom Navigation">
            <div class="mp-bottom-inner">
                <a href="{{ route('dashboard') }}" class="mp-nav-link {{ $activeBottomNav === 'home' ? 'is-active' : '' }}">
                    <i class="fa fa-home"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('account-mutation.quick') }}" class="mp-nav-link {{ $activeBottomNav === 'pin' ? 'is-active' : '' }}">
                    <i class="fa fa-thumb-tack"></i>
                    <span>PIN</span>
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