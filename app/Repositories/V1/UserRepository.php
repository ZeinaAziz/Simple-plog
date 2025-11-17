<?php

namespace App\Repositories\V1;

use App\Models\V1\User;
use App\Interfaces\V1\UserRepositoryInterface;


class UserRepository implements UserRepositoryInterface
{
    public function index(int $perPage)
    {
        return  User::with(['posts','comments'])->paginate($perPage);
    }

    public function show($user)
    {
        return User::with(['posts','comments'])->findOrFail($user->id);
    }

    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }


}
