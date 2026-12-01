<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1. Mencegah Clickjacking (Medium)
        // Memastikan website tidak bisa di-embed di dalam iframe website lain
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // 2. Mencegah MIME Sniffing (Medium)
        // Memaksa browser untuk mengikuti Content-Type yang dideklarasikan
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // 3. Content Security Policy (CSP) (Medium)
        // Mengizinkan script dan style dari domain sendiri, CDN tertentu, dan inline (karena Anda pakai Tailwind/Leaflet)
        // Sesuaikan domain di bawah jika Anda menggunakan font atau script eksternal lainnya
        $csp = "default-src 'self'; "
             . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com; "
             . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://unpkg.com; "
             . "font-src 'self' https://fonts.gstatic.com; "
             . "img-src 'self' data: https:; "
             . "connect-src 'self'; "
             . "frame-ancestors 'self';";
             
        $response->headers->set('Content-Security-Policy', $csp);

        // 4. Tambahan Keamanan (Opsional tapi disarankan)
        // Mencegah browser mengirim Referer ke website lain
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Memaksa koneksi menggunakan HTTPS (jika Anda sudah menggunakan SSL)
        // $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        return $response;
    }
}