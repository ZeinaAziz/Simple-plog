<?php

namespace App\Http\Middleware\V1;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Generate a nonce for CSP
        $nonce = base64_encode(random_bytes(16));
        app()->instance('csp_nonce', $nonce);

        $response = $next($request);

        /*
        |--------------------------------------------------------------------------
        | Strict Security Headers (Enterprise Grade)
        |--------------------------------------------------------------------------
        */

        // Anti Clickjacking
        $response->headers->set('X-Frame-Options', 'DENY');

        // Prevent Content-Type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Referrer Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Disable FLoC, camera, mic, etc.
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), browsing-topics=(), payment=(), fullscreen=()'
        );

        // Enforce HTTPS
        $response->headers->set(
            'Strict-Transport-Security',
            'max-age=63072000; includeSubDomains; preload'
        );


        /*
        |--------------------------------------------------------------------------
        | Content Security Policy (CSP)
        | - Uses 'nonce' for safe inline scripts
        | - Blocks all external JS unless explicitly added
        |--------------------------------------------------------------------------
        */

        $csp = [
            "default-src 'self'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            
            // JS with NONCE
            "script-src 'self' 'nonce-{$nonce}'",

            // Styles (Google Fonts allowed as example)
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",

            // Fonts
            "font-src 'self' https://fonts.gstatic.com",

            // Images
            "img-src 'self' data: blob:",

            // AJAX/WebSockets
            "connect-src 'self'",

            // Media
            "media-src 'self'",

            // Child frames (none)
            "child-src 'none'",

            // Block mixed content
            "block-all-mixed-content",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        /*
        |--------------------------------------------------------------------------
        | Remove server identity leak headers
        |--------------------------------------------------------------------------
        */

        foreach (['Server', 'X-Powered-By'] as $header) {
            if ($response->headers->has($header)) {
                $response->headers->remove($header);
            }
        }

        return $response;
    }
}


// <script nonce="{{ app('csp_nonce') }}">
//     console.log("CSP Nonce Works!");
// </script>
