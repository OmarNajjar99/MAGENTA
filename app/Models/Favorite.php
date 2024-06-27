<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
    ];

    public function product()
    {
        return $this->belongsTo('App\Models\Product');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    
    public function checkFavorite(int $user_id,int $product_id)
    {
        return Favorite::query()
        ->where('user_id', $user_id)
        ->where('product_id', $product_id)
        ->exists();
    }
}