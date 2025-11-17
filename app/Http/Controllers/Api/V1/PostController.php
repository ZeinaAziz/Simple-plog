<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\v1\Post;
use Illuminate\Http\Request;
use App\Services\V1\PostService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Post\StorePostRequest;
use App\Http\Requests\V1\Post\UpdatePostRequest;
use App\Http\Resources\V1\Post\PostResource;
use App\Http\Resources\V1\Post\PostCollection;
use Illuminate\Database\Schema\ForeignIdColumnDefinition;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $posts = $this->postService->index($perPage);
        return $this->formatPaginatedData('Posts retrieved successfully',new PostCollection($posts));
    }

    public function store(StorePostRequest $request)
    {
        $post = $this->postService->store($request->validated());
        return $this->successResponse('Post created successfully',  new PostResource($post), 201);
    }

      /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return $this->successResponse('Posts retrieved successfully', new PostResource($post));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $post = $this->postService->update($request->validated(), $post);
        return $this->successResponse('Post updated successfully', new PostResource($post));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Post $post)
    {
        $this->postService->destroy($post);
        return $this->successResponse('Post deleted successfully');
    }

    public function forceDelete(int $id)
    {
        $this->postService->forceDelete($id);
        return $this->successResponse('Post has been successfully deleted permanently');
    }

    public function restore(int $id)
    {
        $post = $this->postService->restore($id);
        return $this->successResponse('Post restored successfully');
    }

}
