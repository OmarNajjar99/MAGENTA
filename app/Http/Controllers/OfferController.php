<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Offer;
use App\Models\Product;
use App\Models\OfferProduct;
use Illuminate\Http\Request;
use App\Http\Requests\OfferRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\OfferResource;
use App\Notifications\OfferNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\OfferRequest as RequestsOfferRequest;

class OfferController extends Controller
{
    public function __construct(protected Offer $offer, protected Product $product, protected User $user)
    {
        $this->middleware('is_admin')->except(['index', 'show']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offers = $this->offer->getAllActiveOffers();
        return $this->successResponse(['offers' => $offers], "success");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OfferRequest $request)
    {
        try {
            $oldPrices = $this->offer->getOldPrice($request->validated('product_id'))->price;
            // Create the offer without the old price in the array initially
            $offerData = [
                'name' =>  $request->get('name'),
                'start_date' =>  $request->get('start_date'),
                'end_date' =>  $request->get('end_date'),
                'product_id' => $request->get('product_id'),
                'new_price' => $request->get('new_price'),
                'promo_code' =>  $this->offer->generateRandomString(),
                'type' =>  'general',
            ];
            // Add the old prices to the offer data
            if (!empty($oldPrices)) {
                $offerData['old_price'] = $oldPrices;
            }

            // Now create the offer with the complete data
            $offer = $this->offer->create($offerData);
            if ($offer->type == 'general') {
                $users = $this->user->get()->where('type', 'customer');
                foreach ($users as $user) {
                    $user->notify(new OfferNotification($offer, $user));
                }
            }

            return $this->createdResponse(['Offer' => $offer], 'Offer created successfully');
        } catch (\Throwable $th) {
            Log::error("error in store Order:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Offer $offer)
    {
        return $this->successResponse(
            [
                'offer' => OfferResource::make($offer->load('product.media'))
            ],
            "success"
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offer $offer)
    {
        $offer->delete();
        return $this->successResponse('Offer deleted successfully');
    }
    // public function buyOffer(Request $request) 
    // {
        
    // }
}