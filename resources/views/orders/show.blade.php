@extends('layouts.main')

@section('title', 'Order Details')
@section('page_title', 'Order Details')

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order #{{ $order->invoice_number }}</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                        <p><strong>Cashier:</strong> {{ $order->user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        <p><strong>Status:</strong> <span class="badge bg-success">{{ ucfirst($order->status) }}</span></p>
                    </div>
                </div>

                <h5>Order Items</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>৳ {{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>৳ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end">
                    <p>Subtotal: ৳ {{ number_format($order->subtotal, 2) }}</p>
                    <p>Tax: ৳ {{ number_format($order->tax, 2) }}</p>
                    <p>Discount: ৳ {{ number_format($order->discount, 2) }}</p>
                    <h4>Total: ৳ {{ number_format($order->total, 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Print Receipt</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('receipt.print', $order->id) }}" target="_blank" class="btn btn-success w-100">
                    <i class="fas fa-print"></i> View & Print Receipt
                </a>
            </div>
        </div>
    </div>
</div>
@endsection