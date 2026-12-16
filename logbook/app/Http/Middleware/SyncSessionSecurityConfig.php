<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SyncSessionSecurityConfig
{
    /**
     * Sinkronkan flag secure cookie sesi dengan protokol request aktual
     * agar HTTP lokal tidak membuang cookie sesi (penyebab 419 CSRF mismatch)
     * sementara HTTPS di hosting tetap menggunakan Secure cookie.
     */
    public function handle(Request $request, Closure $next): Response
    {
        config(['session.secure' => $request->isSecure()]);

        return $next($request);
    }
}
