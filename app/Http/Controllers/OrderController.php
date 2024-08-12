<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\OrderRequest as RequestsOrderRequest;
use App\Models\OrderDetails;
use App\Notifications\OrderNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class OrderController extends Controller
{
    public function __construct(protected Order $order, protected Cart $cart, protected Product $product, protected User $user)
    {
        $this->middleware('is_admin')->except(['store', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orders = $this->order->getAllOrders();
        return $this->successResponse(['orders' => $orders], "success");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $order = $this->order->create([
                'user_id' => $request->user()->id,
            ]);
            $orderDetails = [];
            foreach ($request->cart as $c) {
                $orderDetails[] = [
                    'order_id' => $order->id,
                    'product_id' => $c['product'],
                    'price' => $c['price'],
                    'quantity' => $c['quantity']
                ];
            }
            OrderDetails::insert($orderDetails);
            DB::commit();
            return $this->createdResponse(['order' => OrderResource::make($order), $orderDetails], "Order added successfully");
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("error in store Order:{$th->getMessage()}");
            return $this->failedResponse();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return $this->successResponse(['order' => $this->order->getOrder($order->id)], "success");
    }
}
