<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function place()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart empty'], 400);
        }

        DB::beginTransaction();

        $total = 0;

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return response()->json(['message' => 'Insufficient stock'], 400);
            }
            $total += $item->quantity * $item->product->price;
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            $item->product->decrement('stock', $item->quantity);
        }

        Cart::where('user_id', auth()->id())->delete();

        DB::commit();

        return response()->json(['message' => 'Order placed', 'order_id' => $order->id]);
    }

    public function list()
    {
        return Order::where('user_id', auth()->id())
            ->with('items.product')
            ->get();
    }
}

