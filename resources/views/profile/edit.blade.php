@extends('layouts.director', ['activeNav' => 'profile'])

@section('page_class', 'mp-page--form')

@section('head_extra')
<style>
    .mp-main--narrow { max-width: 860px; }

    .mp-profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    @media (max-width: 768px) {
        .mp-profile-grid { grid-template-columns: 1fr; }
    }

    .mp-group { margin-bottom: 12px; }
    .mp-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--mp-text-soft);
        margin-bottom: 6px;
    }

    .mp-input {
        display: block;
        width: 100%;
        border: 1.5px solid var(--mp-border);
        border-radius: 12px;
        padding: 10px 13px;
        font-size: 14px;
        color: var(--mp-text);
        background: var(--mp-surface);
        outline: none;
    }

    .mp-input:focus {
        border-color: var(--mp-primary-strong);
        box-shadow: 0 0 0 3px var(--mp-focus-ring);
    }

    .mp-alert-success {
        background: var(--mp-accent-lime-bg);
        color: var(--mp-accent-lime-ink);
        border: 1px solid var(--mp-lime);
        border-radius: 14px;
        padding: 10px 13px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .mp-field-error {
        margin-top: 5px;
        font-size: 12px;
        font-weight: 700;
        color: var(--mp-danger-ink);
    }

    .mp-btn-submit {
        width: 100%;
        border: 1.5px solid var(--mp-primary);
        background: var(--mp-primary-soft-bg);
        color: var(--mp-primary-ink);
        border-radius: 14px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: var(--mp-shadow-btn);
    }

    .mp-btn-submit:hover { filter: brightness(0.98); }
    .mp-btn-submit:active {
        transform: scale(0.98);
        background: var(--mp-primary);
        color: var(--mp-surface);
    }
</style>
@endsection

@section('content')
    @php
        $groupBadge = (isset($activeGroup) && !empty($activeGroup->group_name))
            ? (string) $activeGroup->group_name
            : 'house1';
    @endphp

    @include('partials.page-hero', [
        'heroTitle'  => 'Profil Akun',
        'backUrl'    => route('dashboard'),
        'groupBadge' => $groupBadge,
    ])

    <main class="mp-main mp-main--narrow">
        <div class="mp-profile-grid">
            {{-- PROFIL AKUN --}}
            <section class="mp-card" style="margin-bottom:0;">
                <div class="mp-card-head">
                    <h2 class="mp-card-title">
                        <i class="fa fa-id-card" style="color:var(--mp-primary-strong);margin-right:6px;"></i>
                        Profil Akun
                    </h2>
                    <span class="mp-badge-group">Akun</span>
                </div>

                @if (session('status') === 'profile-updated')
                    <div class="mp-alert-success">
                        <i class="fa fa-check-circle"></i> Profil berhasil diperbarui.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mp-group">
                        <label for="profile-name" class="mp-label">Nama</label>
                        <input id="profile-name" type="text" name="name" class="mp-input"
                            value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="profile-username" class="mp-label">Username</label>
                        <input id="profile-username" type="text" name="username" class="mp-input"
                            value="{{ old('username', $user->username) }}" required>
                        @error('username')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="profile-email" class="mp-label">Email (opsional)</label>
                        <input id="profile-email" type="email" name="email" class="mp-input"
                            value="{{ old('email', $user->email) }}">
                        @error('email')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="mp-btn-submit">
                        <i class="fa fa-save"></i>
                        <span>Simpan Profil</span>
                    </button>
                </form>
            </section>

            {{-- UBAH PASSWORD --}}
            <section class="mp-card" style="margin-bottom:0;">
                <div class="mp-card-head">
                    <h2 class="mp-card-title">
                        <i class="fa fa-lock" style="color:var(--mp-primary-strong);margin-right:6px;"></i>
                        Ubah Password
                    </h2>
                    <span class="mp-badge-group">Keamanan</span>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="mp-alert-success">
                        <i class="fa fa-check-circle"></i> Password berhasil diubah.
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mp-group">
                        <label for="current-password" class="mp-label">Password Saat Ini</label>
                        <input id="current-password" type="password" name="current_password" class="mp-input" required>
                        @error('current_password')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="new-password" class="mp-label">Password Baru</label>
                        <input id="new-password" type="password" name="password" class="mp-input" required>
                        @error('password')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="confirm-password" class="mp-label">Konfirmasi Password Baru</label>
                        <input id="confirm-password" type="password" name="password_confirmation" class="mp-input" required>
                    </div>

                    <button type="submit" class="mp-btn-submit">
                        <i class="fa fa-key"></i>
                        <span>Update Password</span>
                    </button>
                </form>
            </section>
        </div>
    </main>
@endsection