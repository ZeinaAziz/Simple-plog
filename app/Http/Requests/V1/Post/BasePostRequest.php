<?php

namespace App\Http\Requests\V1\Post;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BasePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title'       => $this->input('title') ? trim($this->input('title')) : null,
            'slug'        => $this->input('slug') ? trim($this->input('slug')) : null,
            'content'     => $this->input('content') ? trim($this->input('content')) : null,
            'image'       => $this->input('image') ? trim($this->input('image')) : null,
            'category_id' => $this->input('category_id') ? trim($this->input('category_id')) : null,
            'status'      => $this->input('status') !== null ? (bool)$this->input('status') : false,
            'published_at'=> $this->input('published_at'),
        ]);
    }

    public function attributes(): array
    {
        return [
            'title'       => 'Title',
            'slug'        => 'Slug',
            'content'     => 'Content',
            'image'       => 'Image',
            'category_id' => 'Category',
            'author_id'   => 'Author',
            'status'      => 'Status',
            'published_at'=> 'Published At',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'    => false,
            'message'    => 'Validation failed',
            'data'       => $validator->errors(),
        ], 422));
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255|unique:posts,title',
            'slug'        => 'required|string|max:255|unique:posts,slug',
            'content'     => 'required|string',
            'image'       => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'nullable|boolean',
            'published_at'=> 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'The title field is required.',
            'title.string'        => 'The title must be a string.',
            'title.max'           => 'The title may not be greater than :max characters.',
            'title.unique'        => 'The title has already been taken.',

            'slug.required'       => 'The slug field is required.',
            'slug.string'         => 'The slug must be a string.',
            'slug.max'            => 'The slug may not be greater than :max characters.',
            'slug.unique'         => 'The slug has already been taken.',

            'content.required'    => 'The content field is required.',
            'content.string'      => 'The content must be a string.',

            'image.string'        => 'The image URL must be a string.',
            'image.max'           => 'The image URL may not be greater than :max characters.',

            'category_id.exists'  => 'The selected category does not exist.',

            'status.boolean'      => 'The status must be true or false.',

            'published_at.date'   => 'The published at field must be a valid date.',
        ];
    }
}
