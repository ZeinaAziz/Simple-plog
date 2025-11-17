<?php

namespace App\Http\Requests\V1\Comment;

use App\Models\Comment;

class UpdateCommentRequest extends BaseCommentRequest
{
    public function authorize(): bool
    {
        $comment = $this->route('comment');  
        return auth()->check() && ($comment->user_id === auth()->id()); 
    }

    public function rules(): array
    {
        $base = parent::rules();

        return [
            'post_id'   => 'sometimes|' . $base['post_id'],
            'user_id'   => 'sometimes|' . $base['user_id'],
            'content'   => 'sometimes|' . $base['content'],
            'parent_id' => 'sometimes|' . $base['parent_id'],
            'status'    => 'sometimes|' . $base['status'],
        ];
    }
}
