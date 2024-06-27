<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\CartRequest;
use App\Http\Resources\CartResource;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\CartRequest as RequestsCartRequest;

class CartController extends Controller
{
    public function __construct(protected Cart $cart, protected Product $product)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cart = $this->product::join('carts', 'carts.product_id', '=', 'products.id')
            ->where('carts.user_id', $request->user()->id)
            ->select('products.id', 'products.name', 'products.price', 'carts.user_id', 'carts.quantity')->with(['media'])
            ->paginate($request->get('per_page', 10));

        return $this->successResponse(['cart' => $cart], "success");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CartRequest $request)
    {
        if ($this->cart->checkCart($request->user()->id, $request->product_id)) {
            return response()->json([
                'message' => 'Cart already saved for this user'
            ]);
        }
        try {
            $cartProduct = $this->cart->create([
                'user_id' => $request->user()->id,
                'product_id' => $request->validated('product_id'),
                'quantity' => $request->validated('quantity')
            ]);
            return $this->createdResponse(['cartProduct' => $cartProduct], "Product added to cart successfully");
        } catch (\Throwable $th) {
            Log::error("error in store favorite:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();
        return $this->deletedResponse("Product removed from cart successfully");
    }
}
