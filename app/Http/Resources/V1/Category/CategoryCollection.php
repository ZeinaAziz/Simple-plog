<?php

namespace App\Http\Resources\V1\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\V1\Category\CategoryResource;

class CategoryCollection extends ResourceCollection
{
    public $collects = CategoryResource::class;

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
