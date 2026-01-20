<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->price) {
            $query->where('price', '<=', $request->price);
        }

        if ($request->available) {
            $query->where('stock', '>', 0);
        }

        return view('products.index', [
            'products' => $query->get()
        ]);
    }

}
