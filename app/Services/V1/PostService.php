<?php
namespace App\Services\V1;

use Image;
use App\Models\V1\Post;
use App\Events\PostCreated;
use Illuminate\Support\Facades\Cache;

class PostService
{
    protected $withRelations = ['comments', 'author','category'];

    public function index(int $perPage = 10)
    {
        $page = request('page', 1);
        $cacheKey = "posts_list_page_{$page}_perPage_{$perPage}";

        return Cache::remember($cacheKey, 600, function () use ($perPage) {
            return Post::with($this->withRelations)->paginate($perPage);
        });
    }

    public function store(array $data)
    {
        $data['author_id'] = auth()->id();
        $data['status'] = !empty($data['status']) ? 1 : 0;
        $data['published_at'] = $data['published_at'] ?? null;

        if (isset($data['image'])) {
            $file = $data['image'];
            $imageData = Image::store($file,'posts',true);
            $data['image'] = $imageData['path'];
        }

        $post  = Post::create($data);

        event(new PostCreated($post));

        return $post;
    }

    public function update(array $data, Post $post)
    {
        if (! auth()->user()->can('update', $post)) {
            abort(403);
        }

        if (isset($data['image'])) {
            $file = $data['image'];
            $imageData = Image::replace($post->image ?? null, $file, 'posts', true);
            $data['image'] = $imageData['path'];
        }

        $post->update($data);

        return $post;
    }

    public function destroy(Post $post)
    {
        if (! auth()->user()->can('delete', $post)) {
            abort(403);
        }

        return $post->delete();  
    }

    public function forceDelete(int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);

        if (! auth()->user()->can('forceDelete', $post)) {
            abort(403);
        }

        if ($post->image) {
            Image::delete($post->image, 'public');
        }

        return $post->forceDelete();  
    }

    public function restore(int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);

        if (! auth()->user()->can('restore', $post)) {
            abort(403);
        }

        $post->restore();
        return $post->refresh();
    }

}
