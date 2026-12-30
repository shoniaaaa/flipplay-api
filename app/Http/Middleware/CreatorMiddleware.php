<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CreatorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role !== 'creator') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya creator yang dapat mengakses fitur ini.'
            ], 403);
        }

        return $next($request);
    }
}

