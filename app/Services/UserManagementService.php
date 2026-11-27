<?php

namespace App\Services;

use App\Contracts\Interfaces\UserRepositoryInterface;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers(array $filters = [])
    {
        return $this->userRepository->getAllUsers($filters);
    }

    public function getUserStatistics(): array
    {
        return $this->userRepository->getUserStatistics();
    }

    public function updateUserStatus(
        int $userId,
        UserStatus $status,
        int $adminId
    ) {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        // Akun admin tidak boleh diubah statusnya melalui fitur ini
        if ($user->role === UserRole::ADMIN) {
            throw ValidationException::withMessages([
                'user' => ['Status akun admin tidak dapat diubah melalui fitur ini.'],
            ]);
        }

        // Admin tidak boleh memblokir akunnya sendiri
        if ($userId === $adminId) {
            throw ValidationException::withMessages([
                'user' => ['Anda tidak dapat mengubah status akun sendiri.'],
            ]);
        }

        return $this->userRepository->updateUserStatus($userId, $status);
    }
}
