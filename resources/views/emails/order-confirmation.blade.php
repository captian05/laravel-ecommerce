
<h2>Thank you for your order!</h2>

<p><strong>Order ID:</strong> {{ $order->id }}</p>
<p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y') }}</p>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>₹{{ $item->price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Total: ₹{{ $order->total_price }}</h3>

<p>We’ll process your order shortly </p>
