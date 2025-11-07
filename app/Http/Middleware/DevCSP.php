<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DevCSP
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (app()->environment('local')) { // Hanya di dev
            $csp = "default-src 'self'; " . 
                   "script-src 'self' 'unsafe-eval'; " . // Mengizinkan eval()
                   "style-src 'self' 'unsafe-inline'; " .
                   "img-src 'self' data: https:; " .
                   "font-src 'self' https: data:; " .
                   "connect-src 'self';";

            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
