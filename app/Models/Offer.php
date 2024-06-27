<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'promo_code',
    ];
    
    public function offerProduct()
    {
        return $this->hasMany(OfferProduct::class);
    }
}