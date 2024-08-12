<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Offer extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'product_id',
        'old_price',
        'new_price',
        'promo_code',
        'status',
        'type',
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }


    public function generateRandomString()
    {
        return strtoupper(substr(md5(uniqid(microtime(), true)), 0, 8));
    }

    public function getAllActiveOffers()
    {
        return Product::leftjoin('offers', 'products.id', '=', 'offers.product_id')
            ->whereDate('offers.start_date', '<=', now())
            ->whereDate('offers.end_date', '>=', now())
            ->with(['media'])->get();
    }
    public function getOffer(int $offerId)
    {
        return Product::leftjoin('offers', 'products.id', '=', 'offers.product_id')
            ->whereDate('offers.start_date', '<=', now())
            ->whereDate('offers.end_date', '>=', now())
            ->where('id', $offerId)
            ->with(['media'])->first();
    }
    public function getOldPrice(int $product_id)
    {
        return Product::select('price')->where('id', $product_id)->first();
    }
    public function buy(string $promoCode)
    {
        $offer = Offer::where('promo_code', $promoCode)->find();
        
    }
}