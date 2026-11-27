<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\UserStatus;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
         return response()->json([
            'success' => false,
            'message' => 'Anda belum login'
         ], 401);
        }

        // Tolak akun yang sudah diblokir
        if ($user->status === UserStatus::BLOCKED) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda telah diblokir.',
            ], 403);
        }

        //ambil nilai role dari enum
        $userRole = $user->role?->value;

        if ($userRole === null || !in_array($userRole, $roles, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke halaman ini'
            ], 403);
        }

        return $next($request);
    }
}
