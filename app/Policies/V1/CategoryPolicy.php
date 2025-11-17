<?php

namespace App\Policies\V1;

use App\Models\V1\Category;
use App\Models\V1\User;

class CategoryPolicy
{

    public function before(User $user): ?bool
    {
        if ($user->hasRole('admin')) {
            return true; 
        }
        return null; 
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Category $category): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Category $category): bool
    {
        return false;
    }

    public function delete(User $user, Category $category): bool
    {
        return false;
    }

}
