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
        $csp = $this->contentSecurityPolicy();

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        $scriptSrc = ["'self'", "'unsafe-inline'"];
        $styleSrc = ["'self'", "'unsafe-inline'", 'https://fonts.bunny.net'];
        $fontSrc = ["'self'", 'data:', 'https://fonts.bunny.net'];
        $connectSrc = ["'self'"];

        if (app()->environment(['local', 'testing'])) {
            $viteHttp = [
                'http://localhost:5173',
                'http://127.0.0.1:5173',
                'http://*:5173',
            ];
            $viteWs = [
                'ws://localhost:5173',
                'ws://127.0.0.1:5173',
                'ws://*:5173',
            ];

            $scriptSrc = array_merge($scriptSrc, $viteHttp);
            $connectSrc = array_merge($connectSrc, $viteHttp, $viteWs);
        }

        return implode('; ', [
            "default-src 'self'",
            'script-src '.implode(' ', $scriptSrc),
            'style-src '.implode(' ', $styleSrc),
            "img-src 'self' data: blob:",
            'font-src '.implode(' ', $fontSrc),
            'connect-src '.implode(' ', $connectSrc),
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
    }
}
