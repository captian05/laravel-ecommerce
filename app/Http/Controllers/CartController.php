<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; 
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Product $product)
    {
       
        Cart::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $product->id],
            ['quantity' => DB::raw('quantity + 1')]
        );

        return back();
    }

    public function index()
    {
        return view('cart.index', [
            'items' => Cart::where('user_id', auth()->id())->with('product')->get()
        ]);
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return back();
    }
}
