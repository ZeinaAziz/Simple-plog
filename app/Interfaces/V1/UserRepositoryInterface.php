<?php

namespace App\Interfaces\V1;

interface UserRepositoryInterface
{
    public function index(int $perPage);
    public function show($user);
    public function destroy(int $id);
}
