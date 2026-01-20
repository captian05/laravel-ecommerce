@extends('layouts.app')

@section('content')
<h3>My Orders</h3>

<table class="table table-bordered">
    <tr>
        <th>Order ID</th>
        <th>Total</th>
        <th>Date</th>
    </tr>

    @foreach($orders as $order)
    <tr>
        <td>#{{ $order->id }}</td>
        <td>₹{{ $order->total_price }}</td>
        <td>{{ $order->created_at->format('d M Y') }}</td>
    </tr>
    @endforeach
</table>
@endsection
