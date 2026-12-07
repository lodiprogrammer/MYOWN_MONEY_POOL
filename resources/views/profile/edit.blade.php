@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card-modern h-100">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fa fa-id-card text-primary mr-2"></i>Profil Akun</h6>
                </div>
                <div class="card-body">
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success py-2 small" style="border-radius:12px;">Profil berhasil diperbarui.</div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Nama</label>
                            <input type="text" name="name" class="form-control" style="border-radius:12px;" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Username</label>
                            <input type="text" name="username" class="form-control" style="border-radius:12px;" value="{{ old('username', $user->username) }}" required>
                        </div>

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Email (opsional)</label>
                            <input type="email" name="email" class="form-control" style="border-radius:12px;" value="{{ old('email', $user->email) }}">
                        </div>

                        <button type="submit" class="btn btn-modern-primary btn-sm">
                            <i class="fa fa-save mr-1"></i>Simpan Profil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card-modern h-100">
                <div class="card-header">
                    <h6 class="font-weight-bold mb-0 text-dark"><i class="fa fa-lock text-warning mr-2"></i>Ubah Password</h6>
                </div>
                <div class="card-body">
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success py-2 small" style="border-radius:12px;">Password berhasil diubah.</div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" style="border-radius:12px;" required>
                        </div>

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Password Baru</label>
                            <input type="password" name="password" class="form-control" style="border-radius:12px;" required>
                        </div>

                        <div class="form-group">
                            <label class="small font-weight-bold text-muted">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" style="border-radius:12px;" required>
                        </div>

                        <button type="submit" class="btn btn-modern-primary btn-sm">
                            <i class="fa fa-key mr-1"></i>Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection