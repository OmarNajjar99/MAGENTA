<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\OfferRequest;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\OfferRequest as RequestsOfferRequest;
use App\Notifications\OfferNotification;
use Illuminate\Support\Facades\Notification;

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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OfferRequest $request)
    {
        $promo_code = $this->offer->generateRandomString();
        // try {
            $offer = $this->offer->create([
                'name' =>  $request->validated('name'),
                'start_date' =>  $request->validated('start_date'),
                'end_date' =>  $request->validated('end_date'),
                'promo_code' =>  $promo_code,
                'status' =>  $request->validated('status'),
                'type' =>  $request->validated('type'),
            ]);
            if($offer->type=='general')
            {
                $users=$this->user->get()->where('type','customer');
                // Notification::send($users, new OfferNotification($promo_code));
                foreach($users as $user)
                {
                    $user->notify(new OfferNotification($offer,$user));
                }
            }
            return $this->createdResponse(['Offer' => $offer], 'Offer created successfully');
        // } catch (\Throwable $th) {
        //     Log::error("error in store Order:{$th->getMessage()}");
        //     return $this->failedResponse();
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(Offer $offer)
    {
        return $this->successResponse(['offer' => OfferResource::make($offer)], "success");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OfferRequest $request, Offer $offer)
    {
        try {
            $offer->update([
                'name' =>  $request->validated('name'),
                'start_date' =>  $request->validated('start_date'),
                'end_date' =>  $request->validated('end_date'),
                'status' =>  $request->validated('status'),
                'type' =>  $request->validated('type'),

            ]);
            return $this->createdResponse(['offer' => $offer], 'offer updated successfully');
        } catch (\throwable $th) {
            log::error("error in update offer:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offer $offer)
    {
        $offer->delete();
        return $this->deletedResponse('Offer deleted successfully');
    }
}