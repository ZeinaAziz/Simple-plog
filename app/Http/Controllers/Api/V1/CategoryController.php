<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Category\StoreCategoryRequest;
use App\Http\Requests\V1\Category\UpdateCategoryRequest;
use App\Services\V1\CategoryService;
use App\Http\Resources\V1\Category\CategoryResource;
use App\Http\Resources\V1\Category\CategoryCollection;
use App\Models\v1\Category;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $categories = $this->categoryService->index($perPage);
        return $this->formatPaginatedData('Categories retrieved successfully',new CategoryCollection($categories));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = $this->categoryService->store($request->validated());
        return $this->successResponse('Category created successfully',new CategoryResource($category), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // Route Model Binding
        return $this->successResponse('Category retrieved successfully',new CategoryResource($category) );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category = $this->categoryService->update($request->validated(),$category);
        return $this->successResponse('Category updated successfully', new CategoryResource($category));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category = $this->categoryService->destroy($category);
        return $this->successResponse('Category deleted successfully');
    }

}
