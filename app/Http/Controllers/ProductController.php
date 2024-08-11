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

    public function __construct(protected Product $product)
    {
        $this->middleware('is_admin')->except(['index']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = $this->product::with(['media'])->paginate($request->get('per_page', 10));
        return $this->successResponse(['products' => $products], "success");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        try {
            $product = $this->product->create($request->validated());
            $product->addMedia($request->image)->toMediaCollection('image');
            return $this->createdResponse(['product' => $product], "Product created successfully");
        } catch (\Throwable $th) {
            Log::error("error in store Product:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $this->successResponse(['product' => ProductResource::make($product)], "success");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        try {
            $product->update($request->validated());
            $product->clearMediaCollection('image');
            $product->addMedia($request->image)->toMediaCollection('image');
            return $this->createdResponse(['product' => $product], "Product updated successfully");
        } catch (\Throwable $th) {
            Log::error("error in update Product: {$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return $this->successResponse("Product deleted successfully");
    }
}
