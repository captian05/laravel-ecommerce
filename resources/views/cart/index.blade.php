@extends('layouts.app')

@section('content')
<h3>Your Cart</h3>

<table class="table table-bordered">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    @php $grandTotal = 0; @endphp

    @foreach($items as $item)
        @php 
            $total = $item->quantity * $item->product->price;
            $grandTotal += $total;
        @endphp
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₹{{ $item->product->price }}</td>
            <td>₹{{ $total }}</td>
            <td>
                <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

<h4>Grand Total: ₹{{ $grandTotal }}</h4>

<form method="POST" action="{{ route('order.store') }}">
    @csrf
    <button class="btn btn-success">Place Order</button>
</form>
@endsection
