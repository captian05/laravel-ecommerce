<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

        return response()->json($query->get());
    }
}

