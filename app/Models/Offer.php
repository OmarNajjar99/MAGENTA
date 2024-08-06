<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Offer extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'promo_code',
        'status',
        'type',
    ];

    public function offerProduct()
    {
        return $this->hasMany(OfferProduct::class);
    }


    public function generateRandomString()
    {
        return strtoupper(substr(md5(uniqid(microtime(), true)), 0, 8));
    }
}