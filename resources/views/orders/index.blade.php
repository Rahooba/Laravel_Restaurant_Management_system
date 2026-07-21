@extends('layouts.admin-layout')
@section('title', 'Customer Orders')
@section('content')
<div class="container my-4">
 <h2> Customer Orders</h2>
 @if(count($orders) > 0)
 @foreach($orders as $order)
 <div class="card mb-4 shadow-sm">
 <div class="card-header">
 <strong>Order #{{ $order->id }}</strong>
 <span class="text-muted float-end">{{ $order->created_at->format('Y-m-d H:i') }}</span>
 </div>
 <div class="card-body">
 <p><strong>Customer:</strong> {{ $order->customer_name
}}</p>
 <p><strong>Phone:</strong> {{ $order->customer_phone
}}</p>
 <table class="table table-bordered mt-3">
 <thead>
 <tr>
 <th>Meal</th>
 <th>Quantity</th>
 <th>Unit Price</th>
 <th>Subtotal</th>
 </tr>
 </thead>
 <tbody>
 @php $total = 0; @endphp
 @foreach($order->items as $item)
 @php $subtotal = $item->quantity * $item->price; $total
+= $subtotal; @endphp
 <tr>
 <td>{{ $item->meal->name }}</td>
 <td>{{ $item->quantity }}</td>
 <td>${{ number_format($item->price, 2) }}</td>
 <td>${{ number_format($subtotal, 2) }}</td>
 </tr>
 @endforeach
 <tr class="table-success">
 <td colspan="3"><strong>Total</strong></td>
 <td><strong>${{ number_format($total, 2)
}}</strong></td>
 </tr>
 </tbody>
 </table>
 </div>
 </div>
 @endforeach
 @else
 <p>No orders found.</p>
 @endif
</div>
@endsection
