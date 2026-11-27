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
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        // Periksa password jika pengguna ingin menggantinya
        if (isset($data['new_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Password saat ini tidak sesuai.']
                ]);
            }

            // Pindahkan password baru ke kolom password
            $data['password'] = $data['new_password'];

            // Jangan simpan password saat ini atau nama field baru
            unset($data['current_password'], $data['new_password']);
        }

        return $this->userRepository->updateProfile($userId, $data);
    }

    public function updateProfilePhoto(int $userId, UploadedFile $photo)
    {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        $oldPhoto = $user->profile_photo;

        // Simpan foto baru
        $newPath = $photo->store('profile-photos', 'public');

        if (!$newPath) {
            throw new \RuntimeException('Gagal menyimpan foto profil.');
        }

        try {
            // Perbarui path foto di database
            $updatedUser = $this->userRepository->updateProfile(
                $userId,
                ['profile_photo' => $newPath]
            );

            if (!$updatedUser) {
                throw new \RuntimeException(
                    'Gagal memperbarui data foto profil.'
                );
            }
        } catch (\Throwable $e) {
            // Bersihkan foto baru jika update database gagal
            Storage::disk('public')->delete($newPath);

            throw $e;
        }

        // Hapus foto lama setelah database berhasil diperbarui
        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return $updatedUser;
    }

    public function deleteProfilePhoto(int $userId)
    {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        if (!$user->profile_photo) {
            throw ValidationException::withMessages([
                'profile_photo' => ['Pengguna belum memiliki foto profil.']
            ]);
        }

        $oldPhoto = $user->profile_photo;

        // Perbarui database terlebih dahulu
        $updatedUser = $this->userRepository->updateProfile(
            $userId,
            ['profile_photo' => null]
        );

        if (!$updatedUser) {
            throw new \RuntimeException(
                'Gagal menghapus foto profil dari database.'
            );
        }

        // Hapus file setelah database berhasil diperbarui
        $deleted = Storage::disk('public')->delete($oldPhoto);

        if (!$deleted) {
            throw new \RuntimeException(
                'Foto profil gagal dihapus dari penyimpanan.'
            );
        }

        return $updatedUser;
    }

}
