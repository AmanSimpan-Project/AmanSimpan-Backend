<?php

namespace App\Services;

use App\Contracts\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function updateProfile(int $userId, array $data)
    {
        return $this->userRepository->updateProfile($userId, $data);
    }

    public function updateProfilePhoto(int $userId, UploadedFile $photo)
    {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        $path = $photo->store('profile-photos', 'public');

        if (!$path) {
            throw new \RuntimeException('Gagal menyimpan foto profil.');
        }

        // Hapus foto lama setelah foto baru berhasil disimpan
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        return $this->userRepository->updateProfile($userId, [
            'profile_photo' => $path,
        ]);
    }
}
