<?php

namespace App\Services;

use App\Contracts\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserStatus;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;


class AuthService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(array $data)
    {
        return $this->userRepository->create($data);
    }

    public function login(array $data)
    {
        $user = $this->userRepository->findByIdentifier($data['identifier']);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => ['Email/username atau password salah.']
            ]);
        }

         if ($user->status !== UserStatus::ACTIVE) {
            throw new AuthorizationException(
                'Akun kamu sedang dinonaktifkan.'
            );
        }

        $rememberMe = $data['remember_me'] ?? false;

        $expiresAt = now()->addDays($rememberMe ? 30 : 1);

        $token = $user->createToken('auth_token', ['*'], $expiresAt)->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'expires_at' => $expiresAt,
        ];
    }

    public function logout($user)
    {
        $user->currentAccessToken()?->delete();
    }
}
