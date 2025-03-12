<?php

namespace App\Models;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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

    public function offer()
    {
        return $this->hasMany(Offer::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
    public function getForGrid()
    {
        return QueryBuilder::for(Product::class)->select('products.id', 'products.name as product_name', 'products.price', 'category_id')
            ->allowedFilters([
                'categories.id',
            ])
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->with(['media'])
            ->paginate(request()->get('per_page', 10));
    }
}