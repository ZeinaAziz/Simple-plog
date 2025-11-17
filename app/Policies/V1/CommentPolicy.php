<?php

namespace App\Policies\V1;

use App\Models\V1\Comment;
use App\Models\V1\User;

class CommentPolicy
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

    public function view(User $user, Comment $comment): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function restore(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function forceDelete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function approve(User $user, Comment $comment): bool
    {
        return false; // before
    }

    public function reject(User $user, Comment $comment): bool
    {
        return false;
    }

    public function pending(User $user, Comment $comment): bool
    {
        return false;
    }
}

// 1
// $this->authorize('update', $post);

// 2
// @can('update', $post)
//     <button>Edit</button>
// @endcan

// 3
// @cannot('delete', $post)
//     You cannot delete this post.
// @endcannot

// 4
// Route::delete('/post/{post}', [PostController::class, 'destroy'])
//     ->middleware('can:delete,post');

