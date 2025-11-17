<?php

namespace App\Http\Resources\V1\Comment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'post_id'      => $this->post_id,
            'user'         => [
                'id'              => $this->user->id ?? null,
                'name'            => $this->user->name ?? null,
            ],
            'content'      => $this->content,
            'parent_id'    => $this->parent_id,
            'parent'       => $this->parent ? new self($this->parent) : null,
            'replies'      => self::collection($this->whenLoaded('replies')),
            'status'       => $this->status->value,
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
        ];
    }
}
