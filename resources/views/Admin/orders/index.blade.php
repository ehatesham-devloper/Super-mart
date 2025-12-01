@extends('admin.layouts.app')

@section('content')

<div class="container">
    <h3>Orders List</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Order No.</th>
                <th>User</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Placed At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                    <td>₹{{ number_format($order->total,2) }}</td>

                    <td>
                        <span class="badge 
                            {{ $order->payment_status == 'paid' ? 'bg-success' :
                               ($order->payment_status == 'failed' ? 'bg-danger' : 'bg-warning') }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-info">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>

                    <td>{{ $order->created_at->format('d M, Y') }}</td>

                    <td>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                            View
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
