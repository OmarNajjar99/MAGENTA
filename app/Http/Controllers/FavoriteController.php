<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use App\Http\Requests\FavoriteRequest;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\FavoriteRequest as RequestsFavoriteRequest;


class FavoriteController extends Controller
{
    public function __construct(protected Favorite $favorite, protected Product $product) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $favorites = $this->product::join('favorites', 'favorites.product_id', '=', 'products.id')
            ->where('favorites.user_id', $request->user()->id)
            ->select('products.id', 'products.name', 'products.price', 'favorites.user_id')->with(['media'])
            ->paginate($request->get('per_page', 10));

        return $this->successResponse(['favorites' => $favorites], "success");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FavoriteRequest $request)
    {
        if ($this->favorite->checkFavorite($request->user()->id, $request->product_id)) {
            
            return $this->successResponse("Product allready existed in favorites");
        }
        try {
            $favorite = $this->favorite->create([
                'user_id' => $request->user()->id,
                'product_id' => $request->validated('product_id'),
            ]);
            return $this->createdResponse(['favorite' => $favorite], "Product added to favorite successfully");
        } catch (\Throwable $th) {
            Log::error("error in store favorite:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $this->favorite->where('product_id', $request->product_id)->where('user_id', $request->user()->id)->delete();

        return $this->successResponse("Product removed from favorite successfully");
    }
}