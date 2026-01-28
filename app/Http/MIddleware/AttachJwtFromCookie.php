<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AttachJwtFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('=== AttachJwtFromCookie Middleware ===');
        Log::info('All cookies:', $request->cookies->all());
        
        $token = $request->cookie('token');
        
        if ($token) {
            Log::info('Token found:', ['token' => substr($token, 0, 50) . '...']);
            $request->headers->set('Authorization', 'Bearer ' . $token);
        } else {
            Log::warning('No token cookie found');
        }

        return $next($request);
    }
}