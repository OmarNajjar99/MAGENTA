<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\CategoryRequest as RequestsCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected Category $category)
    {
    }

    /**
 * @SWG\Get(
 *     path="127.0.0.1/MAGENTA/categories",
 *     summary="Get a list of Categories",
 *     tags={"Categories"},
 *     @SWG\Response(response=200, description="Successful operation"),
 *     @SWG\Response(response=400, description="Invalid request")
 * )
 */
    public function index(Request $request)
    {
        $categories = $this->category->paginate($request->get('per_page'));
        return response()->json(['categories' => $categories], Response::HTTP_OK);
    }

    public function store(CategoryRequest $request)
    {
        try {
            $category = $this->category->create($request->validated());
            return response()->json([
                'status' => true,
                'data' => ['category' => CategoryResource::make($category)],
                'message' => 'Category added successfully',
            ], Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            Log::error("error in store category:{$th->getMessage()}");
            return response()->json(status: Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        return response()->json(['category' => CategoryResource::make($category)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, category $category)
    {
        try {
            $category->update($request->validated());

            return response()->json([
                'status' => true,
                'data' => ['category' => $category],
                'message' => 'Category added successfully',
            ], Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error("error in update category: {$th->getMessage()}");
            return response()->json(status: Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}