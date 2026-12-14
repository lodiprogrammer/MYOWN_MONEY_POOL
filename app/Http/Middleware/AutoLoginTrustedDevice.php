<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginTrustedDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            $rawToken = (string) $request->cookie('mp_device_token', '');
            $device = null;

            if ($rawToken !== '') {
                $hash = hash('sha256', $rawToken);
                $device = DB::table('user_trusted_devices')
                    ->where('token_hash', $hash)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->first();
            }

            // Fallback berdasarkan IP + User-Agent yang sama jika cookie terhapus
            if (! $device && $request->ip()) {
                $device = DB::table('user_trusted_devices')
                    ->where('ip_address', $request->ip())
                    ->where('user_agent', substr((string) $request->userAgent(), 0, 500))
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->orderByDesc('last_used_at')
                    ->first();
            }

            if ($device) {
                Auth::loginUsingId($device->user_id, true);
                $request->session()->regenerate();

                DB::table('user_trusted_devices')
                    ->where('id', $device->id)
                    ->update([
                        'ip_address' => $request->ip(),
                        'last_used_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }

        return $next($request);
    }
}
