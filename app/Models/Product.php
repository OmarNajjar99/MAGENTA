<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Support\Str;

class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'price',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function favorite()
    {
        return $this->hasMany(Favorite::class);
    }

    public function orderdetails()
    {
        return $this->hasMany(OrderDetails::class);
    }

    public function offerProduct()
    {
        return $this->hasMany(OfferProduct::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
}