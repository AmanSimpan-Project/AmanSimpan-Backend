<?php

namespace App\Contracts\Interfaces;

use App\Models\User;
use App\Enums\UserStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function findByIdentifier(string $identifier): ?User;

    public function create(array $data): User;

    public function updateProfile(int $userId, array $data): ?User;

    public function findById(int $userId): ?User;

     public function getAllUsers(array $filters = []): LengthAwarePaginator;

    public function getUserStatistics(): array;

    public function updateUserStatus(int $userId, UserStatus $status): ?User;
}
