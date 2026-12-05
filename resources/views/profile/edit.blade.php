<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Password — MYOWN_MONEY_POOL</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }
        header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand { font-weight: 700; font-size: 16px; }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .btn {
            padding: 7px 12px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #1f2937;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn:hover { background: #f9fafb; }
        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
            font-weight: 600;
        }
        .btn-primary:hover { background: #1d4ed8; }
        main {
            max-width: 680px;
            margin: 24px auto;
            padding: 0 16px;
            display: grid;
            gap: 18px;
        }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }
        h2 { margin: 0 0 14px; font-size: 17px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #2563eb; }
        .alert-ok {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .alert-err {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .groups { font-size: 13px; color: #4b5563; margin-top: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="brand">MYOWN_MONEY_POOL</div>
        <div class="nav-actions">
            <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn">Logout</button>
            </form>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Profil Akun</h2>

            @if (session('status') === 'profile-updated')
                <div class="alert-ok">Profil berhasil diperbarui.</div>
            @endif

            @if ($errors->hasAny(['name', 'username', 'email']))
                <div class="alert-err">
                    {{ $errors->first('name') ?: ($errors->first('username') ?: $errors->first('email')) }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required>
                </div>

                <div class="field">
                    <label for="email">Email (opsional)</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Profil</button>
            </form>

            <div class="groups">
                Grup:
                @forelse ($groups as $g)
                    <strong>{{ $g->name }}</strong> ({{ $g->pivot->role }}){{ ! $loop->last ? ', ' : '' }}
                @empty
                    -
                @endforelse
            </div>
        </div>

        <div class="card">
            <h2>Ubah Password</h2>

            @if (session('status') === 'password-updated')
                <div class="alert-ok">Password berhasil diubah.</div>
            @endif

            @if ($errors->hasAny(['current_password', 'password']))
                <div class="alert-err">
                    {{ $errors->first('current_password') ?: $errors->first('password') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="current_password">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                </div>

                <div class="field">
                    <label for="password">Password Baru (min. 8 karakter)</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </main>
</body>
</html>