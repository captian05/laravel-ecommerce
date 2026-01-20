<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; 
use App\Models\Order; 
use App\Models\OrderItem;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->latest()
                       ->get();

        return view('orders.index', compact('orders'));
    }

   public function store()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        $total = $cartItems->sum(fn($item) =>
            $item->quantity * $item->product->price
        );

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total
        ]);

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                abort(400, 'Out of stock');
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            $item->product->decrement('stock', $item->quantity);
        }

        Cart::where('user_id', auth()->id())->delete();
        Mail::to(auth()->user()->email)->send(new OrderConfirmationMail($order));

        return redirect()->route('orders.index');
    }

}
