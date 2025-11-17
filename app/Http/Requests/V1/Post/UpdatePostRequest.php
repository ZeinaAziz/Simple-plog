<?php

namespace App\Http\Requests\V1\Post;

use App\Models\Post;

class UpdatePostRequest extends BasePostRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');  
        return auth()->check() && $post?->author_id === auth()->id();  
    }

    public function rules(): array
    {
        $base = parent::rules();

        return [
            'title'       => 'sometimes|' . $base['title'],
            'slug'        => 'sometimes|' . $base['slug'],
            'content'     => 'sometimes|' . $base['content'],
            'image'       => 'sometimes|' . $base['image'],
            'category_id' => 'sometimes|' . $base['category_id'],
            'author_id'   => 'sometimes|' . $base['author_id'],
            'status'      => 'sometimes|' . $base['status'],
            'published_at'=> 'sometimes|' . $base['published_at'],
        ];
    }
}
