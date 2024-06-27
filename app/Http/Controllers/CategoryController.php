<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\CategoryRequest as RequestsCategoryRequest;

class CategoryController extends Controller
{
    public function __construct(protected Category $category)
    {
        $this->middleware('is_admin')->except(['index']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = $this->category->paginate($request->get('per_page', 10));
        return $this->successResponse(['categories' => $categories], "success");
    }

    public function store(CategoryRequest $request)
    {
        try {
            $category = $this->category->create($request->validated());
            return $this->createdResponse(['category' => $category], "Category created successfully");
        } catch (\Throwable $th) {
            Log::error("error in store category:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        return $this->successResponse(['category' => CategoryResource::make($category)], "success");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, category $category)
    {
        try {
            $category->update($request->validated());
            return $this->createdResponse(['category' => $category], "Category updated successfully");
        } catch (\Throwable $th) {
            Log::error("error in update category: {$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return $this->deletedResponse("Category deleted successfully");
    }
}
