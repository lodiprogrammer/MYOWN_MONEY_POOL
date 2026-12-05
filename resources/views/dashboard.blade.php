<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — MYOWN_MONEY_POOL</title>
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
        .meta { font-size: 13px; color: #6b7280; }
        .logout-btn {
            padding: 7px 12px;
            border: 1px solid #d1d5db;
            background: #fff;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }
        .logout-btn:hover { background: #f9fafb; }
        main {
            max-width: 900px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .panel {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }
        h1 { margin: 0 0 8px; font-size: 20px; }
        p { margin: 0; color: #4b5563; font-size: 14px; }
    </style>
</head>
<body>
    <header>
        <div>
            <div class="brand">MYOWN_MONEY_POOL</div>
            <div class="meta">
                Grup: <strong>{{ $activeGroup?->name ?? '-' }}</strong>
                @if ($roleInGroup)
                    ({{ $roleInGroup }})
                @endif
            </div>
        </div>
        <a href="{{ route('profile.edit') }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </header>

    <main>
        <div class="panel">
            <h1>Halo, {{ $user->name }} (@ {{ $user->username }})</h1>
            <p>Login berhasil. Modul pools, accounts, categories, dan transaksi siap disusun di tahap berikutnya.</p>
        </div>
    </main>
</body>
</html>