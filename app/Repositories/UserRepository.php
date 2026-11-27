<?php

namespace App\Repositories;

use App\Contracts\Interfaces\UserRepositoryInterface;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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

    public function getAllUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::query();

        // Pencarian username atau email
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter role
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Filter status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter tanggal mulai bergabung
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        // Filter tanggal akhir bergabung
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function getUserStatistics(): array
    {
        return [
            'total' => User::count(),
            'active' => User::where('status', UserStatus::ACTIVE)->count(),
            'blocked' => User::where('status', UserStatus::BLOCKED)->count(),
        ];
    }

    public function updateUserStatus(
        int $userId,
        UserStatus $status
    ): ?User {
        $user = User::find($userId);

        if (!$user) {
            return null;
        }

        $user->status = $status;
        $user->save();

        return $user->fresh();
    }
}
