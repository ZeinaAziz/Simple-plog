<?php

namespace App\Http\Requests\V1\Comment;

use Illuminate\Foundation\Http\FormRequest;

class BaseCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // Allow all users to submit the request (you can adjust this if needed)
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'content' => $this->input('content') ? trim($this->input('content')) : null,
            'status'  => $this->input('status') ? trim($this->input('status')) : 'pending',
        ]);
    }

    public function attributes(): array
    {
        return [
            'post_id'   => 'Post',
            'user_id'   => 'User',
            'content'   => 'Content',
            'parent_id' => 'Parent Comment',
            'status'    => 'Status',
        ];
    }

    public function rules(): array
    {
        return [
            'post_id'   => 'required|exists:posts,id',  // Ensure the comment is attached to a valid post
            'user_id'   => 'nullable|exists:users,id',  // User is optional but must exist if provided
            'content'   => 'required|string',
            'parent_id' => 'nullable|exists:comments,id',  // Ensure parent comment exists (if any)
            'status'    => 'required|in:pending,approved,rejected',  // Status can only be one of these
        ];
    }

    public function messages(): array
    {
        return [
            'post_id.required'   => 'The post field is required.',
            'post_id.exists'     => 'The selected post does not exist.',

            'user_id.exists'     => 'The selected user does not exist.',

            'content.required'   => 'The content field is required.',
            'content.string'     => 'The content must be a string.',

            'parent_id.exists'   => 'The selected parent comment does not exist.',

            'status.required'    => 'The status field is required.',
            'status.in'          => 'The status must be one of: pending, approved, rejected.',
        ];
    }
}
