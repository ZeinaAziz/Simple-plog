<?php

namespace App\Http\Resources\V1\Post;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'            => $this->id,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'content'       => $this->content,
            'image'         => $this->image ? url('storage/' . $this->image) : null,
            'category_id'   => $this->category_id,
            'author_id'     => $this->author_id,
            'status'        => (bool) $this->status,
            'published_at'  => $this->published_at ? $this->published_at->toDateTimeString() : null,
            'created_at'    => $this->created_at->toDateTimeString(),
            'updated_at'    => $this->updated_at->toDateTimeString(),
            'deleted_at'    => $this->deleted_at ? $this->deleted_at->toDateTimeString() : null,
        ];
    }
}
