<?php

namespace App\Services\V1;

use App\Models\V1\Category;

class CategoryService
{
    public function index(int $perPage = 10)
    {
        return Category::with('posts')->paginate($perPage);
    }

    public function store(array $data)
    {
        $this->authorizeAction('create', Category::class);

        return Category::create($data);
    }

    public function update(array $data, Category $category)
    {
        $this->authorizeAction('update', $category);

        $category->update($data);
        return $category;
    }

    public function destroy(Category $category)
    {
        $this->authorizeAction('delete', $category);

        return $category->delete();
    }

    protected function authorizeAction(string $ability, $model)
    {
        if (! auth()->user()->can($ability, $model)) {
            abort(403, 'You are not allowed to perform this action.');
        }
    }
}

