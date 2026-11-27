<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Http\Requests\UserManagementRequest;
use App\Http\Resources\UserManagementResource;
use App\Services\UserManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserManagementController extends Controller
{
    protected UserManagementService $userManagementService;

    public function __construct(UserManagementService $userManagementService)
    {
        $this->userManagementService = $userManagementService;
    }

    // Menampilkan daftar pengguna
    public function index(
        UserManagementRequest $request
    ): AnonymousResourceCollection {
        $filters = $request->safe()->only([
            'search',
            'role',
            'status',
            'date_from',
            'date_to',
        ]);

        $users = $this->userManagementService->getAllUsers($filters);

        return UserManagementResource::collection($users);
    }

    // Menampilkan statistik pengguna
    public function statistics(): JsonResponse
    {
        $statistics = $this->userManagementService->getUserStatistics();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil statistik pengguna.',
            'data' => $statistics,
        ], 200);
    }

    // Mengubah status akun pengguna
    public function updateStatus(
        UserManagementRequest $request,
        int $id
    ): JsonResponse {
        $data = $request->validated();

        $user = $this->userManagementService->updateUserStatus(
            $id,
            UserStatus::from($data['new_status']),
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
            'message' => 'Status akun berhasil diperbarui.',
            'data' => new UserManagementResource($user),
        ], 200);
    }
}
