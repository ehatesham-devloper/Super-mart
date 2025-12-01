@extends('admin.layouts.app')

@section('content')

<div class="container">

    <h3>Order Details (#{{ $order->order_number }})</h3>

    <hr>

    <h5>Customer Info</h5>
    <p><strong>Name:</strong> {{ $order->user->name ?? 'Guest User' }}</p>
    <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>

    <h5>Shipping Address</h5>
    <p>{{ $order->address->address_line1 }}</p>
    <p>{{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->postal_code }}</p>

    <hr>

    <h5>Order Items</h5>

    <table class="table table-bordered">
        <tr class="table-secondary">
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
        </tr>

        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>₹{{ $item->price }}</td>
                <td>₹{{ $item->price * $item->quantity }}</td>
            </tr>
        @endforeach
    </table>

    <h5>Total Amount: ₹{{ $order->total }}</h5>

    <hr>

    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
        @csrf

        <label>Order Status</label>
        <select name="status" class="form-control w-50">
            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <button class="btn btn-success mt-2">Update</button>
    </form>

</div>

@endsection

{{-- 
 This page is order Details page
 --}}
