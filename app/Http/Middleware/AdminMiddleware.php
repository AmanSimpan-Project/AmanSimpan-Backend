<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== UserRole::ADMIN) {
            return response()->json([
                'message' => 'Akses ditolak, hanya admin yang dapat mengakses fitur ini'
            ], 403);
        }
        return $next($request);
    }
}
