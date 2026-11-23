<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Throwable;
use App\Http\Resources\RegisterResource;
use App\Http\Resources\LoginResource;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Menjalankan proses penyimpanan dalam database transaction.
            $user = DB::transaction(function () use ($data) {
                return $this->authService->register($data);
            });

            // Mengembalikan data user tanpa password dan remember_token.
            return response()->json([
                'success' => true,
                'message' => 'Registrasi berhasil.',
                'data' => new RegisterResource($user),
            ], 201);

        } catch (Throwable $th) {
            // Mencatat error untuk keperluan debugging.
            Log::error('Register Error: ' . $th->getMessage());

            // Tidak menampilkan detail error internal kepada pengguna.
            return response()->json([
                'success' => false,
                'message' => 'Registrasi gagal. Silakan coba lagi.',
            ], 500);
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            // Mengambil identifier, password, dan remember_me yang tervalidasi.
            $data = $request->validated();

            // Menjalankan proses login melalui AuthService.
            $result = $this->authService->login($data);

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil.',
                'data' => new LoginResource((object) $result)
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email/username atau password salah.',
                'errors' => $e->errors(),
            ], 422);

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 403);

        } catch (Throwable $th) {
            Log::error('Login Error: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Login gagal. Silakan coba lagi.',
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            // Mengambil user yang sedang terautentikasi.
            $user = $request->user();

            // Meminta AuthService menghapus token aktif milik user.
            $this->authService->logout($user);

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil.',
            ], 200);

        } catch (Throwable $th) {
            Log::error('Logout Error: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Logout gagal. Silakan coba lagi.',
            ], 500);
        }
    }
}
