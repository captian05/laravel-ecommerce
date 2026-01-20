@extends('layouts.app')

@section('content')
<h3>Products</h3>

<form method="GET" class="row mb-3">
    <div class="col-md-3">
        <input type="number" name="price" class="form-control" placeholder="Max Price">
    </div>
    <div class="col-md-3">
        <select name="available" class="form-control">
            <option value="">Availability</option>
            <option value="1">In Stock</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Action</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>₹{{ $product->price }}</td>
        <td>{{ $product->stock }}</td>
        <td>
            @auth
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <button class="btn btn-success btn-sm">Add to Cart</button>
                    </form>
                @else
                    <span class="text-danger">Out of Stock</span>
                @endif
            @endauth
        </td>
    </tr>
    @endforeach
</table>
@endsection
