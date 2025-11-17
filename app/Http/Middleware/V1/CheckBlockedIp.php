<?php
namespace App\Http\Middleware\V1;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CheckBlockedIp
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        if (Cache::has('blocked_ip:' . $ip)) {
            throw ThrottleRequestsException;
            Log::warning('Blocked IP tried to access', [
                'ip'      => $ip,
                'url'     => $request->fullUrl(),
                'time'    => now(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Your IP is temporarily blocked due to too many requests.'
            ], 429);
        }

        return $next($request);
    }
}
