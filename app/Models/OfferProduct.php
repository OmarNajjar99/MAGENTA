<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferProduct extends Model
{
    use HasFactory;

    public function offer()
    {
        return $this->belongsTo('App\Models\Offer');
    }

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }
}