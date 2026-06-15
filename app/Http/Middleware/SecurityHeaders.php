<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Ajoute les headers de sécurité HTTP sur toutes les réponses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Empêche le clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Empêche le MIME sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Active le filtre XSS du navigateur
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Contrôle les informations de référent
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions API
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS en production uniquement
        if (app()->environment('production')) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
