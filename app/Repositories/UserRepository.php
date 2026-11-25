<?php

namespace App\Repositories;

use App\Contracts\Interfaces\UserRepositoryInterface;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function findByIdentifier(string $identifier): ?User
    {
        return User::where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();
    }

    public function create(array $data): User
    {
        $user = new User();

        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->role = UserRole::USER;
        $user->status = UserStatus::ACTIVE;

        $user->save();

        return $user;
    }

    public function updateProfile(int $userId, array $data): ?User
    {
        $user = User::find($userId);

        if (!$user) {
            return null;
        }

        $user->update($data);

        return $user->fresh();
    }

    public function findById(int $userId): ?User
    {
        return User::find($userId);
    }
}
