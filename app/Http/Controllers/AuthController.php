<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\ProfilePhotoRequest;
use Illuminate\Support\Facades\Storage;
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
use App\Http\Resources\UserResource;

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

    public function profile(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil profil pengguna.',
            'data' => new UserResource($request->user()),
        ], 200);
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->authService->updateProfile(
            $request->user()->id,
            $request->validated()
        );

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => new UserResource($user),
        ], 200);
    }

    public function uploadProfilePhoto(ProfilePhotoRequest $request): JsonResponse
    {
        $user = $this->authService->updateProfilePhoto(
            $request->user()->id,
            $request->file('profile_photo')
        );

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui.',
            'data' => new UserResource($user),
        ], 200);
    }

    public function deleteProfilePhoto(Request $request): JsonResponse
    {
        $user = $this->authService->deleteProfilePhoto(
            $request->user()->id
        );

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil dihapus.',
        ], 200);
    }

}
