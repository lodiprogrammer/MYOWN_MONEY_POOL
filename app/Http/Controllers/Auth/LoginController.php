<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const DEVICE_COOKIE = 'mp_device_token';
    private const DEVICE_TTL_MINUTES = 60 * 24 * 365; // 1 tahun

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'alpha_dash'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember', true);

        if (Auth::attempt([
            'username' => strtolower(trim($credentials['username'])),
            'password' => $credentials['password'],
            'is_active' => true,
        ], $remember)) {
            $request->session()->regenerate();

            $userId = Auth::id();
            $rawToken = bin2hex(random_bytes(32));

            DB::table('user_trusted_devices')->insert([
                'user_id' => $userId,
                'token_hash' => hash('sha256', $rawToken),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'last_used_at' => now(),
                'expires_at' => now()->addYear(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            cookie()->queue(cookie(
                self::DEVICE_COOKIE,
                $rawToken,
                self::DEVICE_TTL_MINUTES
            ));

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('username', 'remember'))
            ->withErrors([
                'username' => 'Username atau password salah, atau akun tidak aktif.',
            ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        $rawToken = (string) $request->cookie(self::DEVICE_COOKIE, '');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($rawToken !== '') {
            DB::table('user_trusted_devices')
                ->where('token_hash', hash('sha256', $rawToken))
                ->delete();
        }

        if ($userId && $request->ip()) {
            DB::table('user_trusted_devices')
                ->where('user_id', $userId)
                ->where('ip_address', $request->ip())
                ->delete();
        }

        cookie()->queue(cookie()->forget(self::DEVICE_COOKIE));

        return redirect()->route('login');
    }
}
