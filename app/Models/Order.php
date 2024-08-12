<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'user_id',
        'order_date',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function orderdetails()
    {
        return $this->hasMany(OrderDetails::class);
    }
    public function getCart(int $userId)
    {
        return Cart::select([
            'id',
            'user_id',
            'product_id',
            'quantity',
        ])->where('user_id', $userId)->get();
    }

    public function getAllOrders()
    {
        return Order::leftjoin('users', 'users.id', '=', 'orders.user_id')
            ->leftjoin('order_details', 'orders.id', '=', 'order_details.order_id')
            ->leftjoin('products', 'products.id', '=', 'order_details.product_id')
            ->select('orders.id', 'orders.created_at as order_date', 'users.id as user_id', 'users.name', 'users.email', 'users.phone', Product::raw('SUM(products.price) as total_sales'))
            ->groupBy('orders.id','orders.id', 'orders.created_at', 'users.id', 'users.name', 'users.email', 'users.phone')
            ->paginate(request()->get('per_page', 10));
    }

    public function getOrder(int $orderID)
    {
        return Product::leftjoin('order_details', 'products.id', '=', 'order_details.order_id')
            ->leftjoin('orders', 'orders.id', '=', 'order_details.product_id')
            ->leftjoin('users', 'orders.user_id', '=', 'users.id')
            ->select('users.email', 'users.phone', 'orders.id', 'orders.created_at as order_date', 'users.name', 'products.name', 'products.price', Product::raw('SUM(products.price) as total_sales'))
            ->groupBy('orders.id','orders.id', 'orders.created_at', 'users.name', 'users.email', 'users.phone', 'products.name', 'products.price') 
            ->where('orders.id', $orderID)->with(['media'])->get();
    }
    
    public function getProduct($cart)
    {
        
        $productId=[];
        $i=0;
        foreach ($cart as $c) {
            $productId[$i] = $c['product'];
            $orderdetails[$i]['quantity']=$c['quantity'];
            $i++;
        }
        $products = Product::whereIn('id',$productId)->get();
        $i=0;
        foreach ($products as $product) {
            $orderDetails[$i]['id'] = $product['id'];
            $orderDetails[$i]['name'] = $product['name'];
            $orderDetails[$i]['price']= $product['price'];
            $i++;
        }
        return $orderDetails;
    }
}