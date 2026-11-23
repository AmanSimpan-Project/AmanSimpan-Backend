<?php

namespace App\Contracts\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findByIdentifier(string $identifier): ?User;

    public function create(array $data): User;
}
