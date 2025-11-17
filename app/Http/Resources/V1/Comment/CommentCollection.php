<?php

namespace App\Http\Resources\V1\Comment;

use Illuminate\Http\Request;
use App\Http\Resources\V1\Comment\CommentResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CommentCollection extends ResourceCollection
{
    public $collects = CommentResource::class;

    public function toArray(Request $request)
    {
        return $this->collection;
    }

    // Pagination
    public function with(Request $request): array
    {
        return [
            'pagination' => [
                'total'           => $this->resource->total(),
                'current_page'    => $this->resource->currentPage(),
                'last_page'       => $this->resource->lastPage(),
                'per_page'        => $this->resource->perPage(),
            ]
        ];
    }
}
