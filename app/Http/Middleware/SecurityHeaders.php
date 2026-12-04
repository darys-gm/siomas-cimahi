<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1. Mencegah Clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // 2. Mencegah MIME Sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // 3. Content Security Policy (CSP) - DIPERBARUI
        // Kita mengizinkan domain CDN yang Anda gunakan (jsdelivr, unpkg, tailwind, dll)
        // serta 'unsafe-inline' dan 'unsafe-eval' karena Tailwind CDN dan Swiper membutuhkannya.
        $csp = "default-src 'self'; "
             . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com https://cdnjs.cloudflare.com; "
             . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://unpkg.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; "
             . "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; "
             . "img-src 'self' data: https: blob:; "
             . "connect-src 'self' https:; "
             . "frame-ancestors 'self';";
             
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}