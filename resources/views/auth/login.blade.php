@extends('layouts.director', ['isAuth' => true])

@section('style')
<style>
    .mp-login-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 14px;
    }

    .mp-login-box {
        width: 100%;
        max-width: 400px;
    }

    .mp-pw-wrap {
        position: relative;
    }

    .mp-pw-input {
        padding-right: 44px;
    }

    .mp-pw-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #64748b;
        padding: 6px;
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
    }

    .mp-pw-toggle:hover {
        color: #b45309;
    }

    .mp-auth-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 4px 0 16px;
        font-size: 13px;
    }

    .mp-remember-lbl {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #475569;
        font-weight: 600;
        cursor: pointer;
        user-select: none;
    }

    .mp-remember-lbl input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #d97706;
        cursor: pointer;
    }
</style>
@endsection

@section('content')
    <div class="mp-login-shell">
        <div class="mp-login-box">
            @if (session('status'))
                <div class="mp-alert-status">
                    <i class="fa fa-check-circle"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mp-alert-error">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <section class="mp-card" style="margin-bottom:0;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="mp-logo-box">
                            <i class="fa fa-pie-chart"></i>
                        </div>
                        <div>
                            <h1 style="margin:0; font-size:17px; font-weight:800; color:#0f172a;">Masuk ke Money Pool</h1>
                            <small style="color:#64748b; font-size:12px;">Akses grup keuangan, mutasi, dan buku besar</small>
                        </div>
                    </div>
                    <span class="mp-badge-group">house1</span>
                </div>

                <form id="loginForm" method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="mp-group">
                        <label for="username" class="mp-label">Username *</label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            class="mp-input {{ $errors->has('username') ? 'is-invalid-field' : '' }}"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>

                    <div class="mp-group">
                        <label for="password" class="mp-label">Password *</label>
                        <div class="mp-pw-wrap">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="mp-input mp-pw-input {{ $errors->has('password') ? 'is-invalid-field' : '' }}"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="mp-pw-toggle" id="btnTogglePassword" aria-label="Tampilkan atau sembunyikan password">
                                <i class="fa fa-eye" id="iconTogglePassword"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mp-auth-meta">
                        <label class="mp-remember-lbl">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                                {{ old('remember', true) ? 'checked' : '' }}
                            >
                            <span>Ingat perangkat ini (Auto Login)</span>
                        </label>
                    </div>

                    <button type="submit" class="mp-btn-submit">
                        <i class="fa fa-sign-in"></i> Masuk
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const { warn } = window.mpShared;

    $('#btnTogglePassword').on('click', function () {
        const $pw = $('#password');
        const $ico = $('#iconTogglePassword');
        const isPass = $pw.attr('type') === 'password';
        $pw.attr('type', isPass ? 'text' : 'password');
        $ico.toggleClass('fa-eye', !isPass).toggleClass('fa-eye-slash', isPass);
    });

    $('#username, #password').on('input', function () {
        $(this).removeClass('is-invalid-field');
    });

    $('#loginForm').on('submit', function (e) {
        const $user = $('#username');
        const $pass = $('#password');
        $user.removeClass('is-invalid-field');
        $pass.removeClass('is-invalid-field');

        if (!String($user.val() || '').trim()) {
            e.preventDefault();
            $user.addClass('is-invalid-field').focus();
            warn('Username wajib diisi.', 'Username Kosong');
            return;
        }

        if (!String($pass.val() || '')) {
            e.preventDefault();
            $pass.addClass('is-invalid-field').focus();
            warn('Password wajib diisi.', 'Password Kosong');
        }
    });
})(jQuery);
</script>
@endsection