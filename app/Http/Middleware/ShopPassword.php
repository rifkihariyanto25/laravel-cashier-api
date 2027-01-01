<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/** Satu kata sandi untuk halaman produk dan API. Tidak berlaku bila SHOP_PASSWORD kosong. */
class ShopPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = (string) config('app.shop_password');

        if ($password === '' || $request->is('up')) {
            return $next($request);
        }

        $key = 'shop-password:'.$request->ip();
        $given = (string) $request->getPassword();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return $this->refuse($request, 429, 'Terlalu banyak percobaan. Coba lagi satu menit lagi.');
        }

        if (! hash_equals($password, $given)) {
            // Kunjungan pertama dari browser belum membawa kata sandi, jadi tidak dihitung
            if ($given !== '') {
                RateLimiter::hit($key);
            }

            return $this->refuse($request, 401, 'Kata sandi toko salah.')
                ->withHeaders(['WWW-Authenticate' => 'Basic realm="Laci", charset="UTF-8"']);
        }

        return $next($request);
    }

    private function refuse(Request $request, int $status, string $message)
    {
        return $request->is('api/*')
            ? response()->json(['success' => false, 'message' => $message], $status)
            : response($message, $status);
    }
}
