<?php

namespace App\Services\V1;

use App\Enums\V1\CommentStatus;
use App\Models\V1\Comment;

class CommentService
{
    protected $withRelations = ['user', 'post', 'parent', 'replies'];

    public function index(int $perPage = 10)
    {
        return Comment::with($this->withRelations)->paginate($perPage);
    }

    public function store(array $data)
    {
        $data['user_id'] = auth()->id();
        $data['status'] = $data['status'] ?? CommentStatus::PENDING;

        $comment = Comment::create($data);

        return $comment;
    }

    public function update(array $data, Comment $comment)
    {
        // Policy
        if (! auth()->user()->can('update', $comment)) {
            abort(403, 'You are not allowed to update this comment.');
        }

        $comment->update($data);

        return $comment->fresh($this->withRelations);
    }

    public function commentApproval(Comment $comment)
    {
        // Policy check
        if (! auth()->user()->can('approve', $comment)) {
            abort(403, 'You are not allowed to approve comments.');
        }

        $comment->update([
            'status' => CommentStatus::APPROVED
        ]);

        return $comment->fresh($this->withRelations);
    }

    public function commentRegected(Comment $comment)
    {
        //  Policy check
        if (! auth()->user()->can('reject', $comment)) {
            abort(403, 'You are not allowed to reject comments.');
        }

        $comment->update([
            'status' => CommentStatus::REGECTED
        ]);

        return $comment->fresh($this->withRelations);
    }

    public function commentPending(Comment $comment)
    {
        //  Policy check
        if (! auth()->user()->can('pending', $comment)) {
            abort(403, 'You are not allowed to change status to pending.');
        }

        $comment->update([
            'status' => CommentStatus::PENDING
        ]);

        return $comment->fresh($this->withRelations);
    }

    public function getRegectedComments()
    {
        return Comment::status(CommentStatus::REGECTED)->paginate(10);
    }
}
