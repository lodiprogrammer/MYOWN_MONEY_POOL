<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — MYOWN_MONEY_POOL</title>
    <!-- Favicon Online (Tema Keuangan) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('icon/logo.png') }}">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('css/app-layout.css') }}?v={{ time() }}">

    <style>
        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 14px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
        }

        .login-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e0f2fe;
            color: #0284c7;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .login-input {
            border-radius: 12px !important;
        }

        .login-submit-btn {
            border-radius: 12px !important;
            padding-top: 8px;
            padding-bottom: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-card">
            <div class="soft-card mb-0">
                <div class="soft-card-header">
                    <div class="login-brand-badge">
                        <i class="fa fa-wallet"></i>
                        <span>MYOWN_MONEY_POOL</span>
                    </div>
                    <h6 class="font-weight-bold mb-1">Masuk ke Money Pool</h6>
                    <small class="text-muted d-block">Akses grup keuangan, mutasi, dan buku besar</small>
                </div>

                <div class="soft-card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 small mb-3" style="border-radius: 12px;">
                            <i class="fa fa-exclamation-triangle mr-1"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="username" class="small font-weight-bold">Username</label>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                class="form-control form-control-sm login-input"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>

                        <div class="form-group">
                            <label for="password" class="small font-weight-bold">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control form-control-sm login-input"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                        </div>

                        <div class="custom-control custom-checkbox mb-3">
                            <input
                                type="checkbox"
                                class="custom-control-input"
                                id="remember"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <label class="custom-control-label small" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-sm btn-soft-yellow btn-block login-submit-btn">
                            <i class="fa fa-sign-in mr-1"></i>Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>