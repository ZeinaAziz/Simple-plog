<?php

namespace App\Services\V1;

use App\Interfaces\V1\UserRepositoryInterface;


class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index(int $perPage = 10)
    {
        return $this->userRepository->index($perPage);
    }

    public function show($user)
    {
        return $this->userRepository->show($user);
    }

    public function destroy(int $id)
    {
        return $this->userRepository->destroy($id);
    }

}
