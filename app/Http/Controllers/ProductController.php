<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\ProductRequest as RequestsProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected Product $Product)
    {
    }
    public function index(Request $request)
    {
        $Products = $this->Product->paginate($request->get('per_page'));
        return response()->json(['Products' => $Products], Response::HTTP_OK);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = category::all();
        return response()->json(['categories' => $categories], Response::HTTP_NO_CONTENT);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        try {
            $Product = $this->Product->create($request->validated());
            $Product->addMedia($request->image)->toMediaCollection('image');
            return response()->json([
                'status' => true,
                'data' => ['Product' => ProductResource::make($Product->load('media'))],
                'message' => 'Product added successfully',
            ], Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            Log::error("error in store Product:{$th->getMessage()}");
            return response()->json(status: Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $Product)
    {
        return response()->json(['Product' => ProductResource::make($Product)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $Product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $Product)
    {
        try {
            $Product->update($request->validated());
            $Product->clearMediaCollection('image');
            $Product->addMedia($request->image)->toMediaCollection('image');

            return response()->json([
                'status' => true,
                'data' => ['Product' => $Product],
                'message' => 'Product added successfully',
            ], Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error("error in update Product: {$th->getMessage()}");
            return response()->json(status: Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $Product)
    {
        $Product->delete();
        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}