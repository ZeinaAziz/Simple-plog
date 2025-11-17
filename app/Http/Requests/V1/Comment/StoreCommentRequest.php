<?php

namespace App\Http\Requests\V1\Comment;

use App\Http\Requests\V1\Comment\BaseCommentRequest;

class StoreCommentRequest extends BaseCommentRequest
{
    public function authorize(): bool
    {
        return auth()->check();  
    }

    public function rules(): array
    {
        $rules = parent::rules();  

        return $rules;
    }
}
