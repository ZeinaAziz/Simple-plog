<?php
namespace App\Repositories\V1;

use App\Models\v1\User;
use App\Interfaces\V1\AuthRepositoryInterface;


class AuthRepository implements AuthRepositoryInterface
{
    public function createUser(array $data)
    {
        return User::create($data);
    }

    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }
}
