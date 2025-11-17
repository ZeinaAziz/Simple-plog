<?php

namespace App\Http\Resources\V1\User;

use Illuminate\Http\Request;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    public $collects = UserResource::class;

    public function toArray(Request $request)
    {
        return  $this->collection ;
    }

    //  pagination
    public function with(Request $request): array
    {
        return [
            'pagination' => [
                'total'           =>  $this->resource->total(),
                'current_page'    =>  $this->resource->currentPage(),
                'last_page'       =>  $this->resource->lastPage(),
                'per_page'        =>  $this->resource->perPage(),
            ]
        ];
    }
}
