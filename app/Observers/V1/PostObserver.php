<?php
namespace App\Observers\V1;

use App\Models\V1\Post;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PostObserver
{

    public function saving(Post $post)
    {
        if ($post->status && !$post->published_at) {
            $post->published_at = Carbon::now();
        }
    }

    public function saved(Post $post)
    {
        $this->clearPostCache();
    }

    public function deleted(Post $post)
    {
        $this->clearPostCache();
    }

    public function restored(Post $post)
    {
        $this->clearPostCache();
    }

    public function forceDeleted(Post $post)
    {
        $this->clearPostCache();
    }

    private function clearPostCache()
    {
        $perPage = 10;
        $lastPage = Post::count() / $perPage;

        for ($page = 1; $page <= ceil($lastPage); $page++) {
            Cache::forget('posts_list_page_' . $page . "_perPage_{$perPage}");
        }
    }
}
