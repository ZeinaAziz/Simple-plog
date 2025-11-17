<?php

namespace App\Policies\V1;

use App\Models\V1\Post;
use App\Models\V1\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
       public function before(User $user)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }

    public function restore(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }
}
