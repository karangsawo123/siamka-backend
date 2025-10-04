<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // cek apakah user login & punya role
        if (
            !$request->user() || 
            !$request->user()->role || 
            strtolower($request->user()->role->nama_role) !== strtolower($role)
        ) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        // kalau lolos, lanjut ke request berikutnya
        return $next($request);
    }
}
