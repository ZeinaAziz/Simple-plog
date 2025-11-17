<?php
namespace App\Interfaces\V1;

interface AuthRepositoryInterface
{
    public function createUser(array $data);
    public function findByEmail(string $email);
}
