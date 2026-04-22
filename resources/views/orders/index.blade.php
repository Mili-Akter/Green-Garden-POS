@extends('layouts.main')

@section('title', 'Orders')
@section('page_title', 'Order History')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('orders.search') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search by Invoice</label>
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="INV-000001">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">All Orders</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Date</th>
                        <th>Cashier</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->invoice_number }}</td>
                        <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>৳ {{ number_format($order->total, 2) }}</td>
                        <td>
                            @if($order->payment_method == 'cash')
                                <span class="badge bg-success">Cash</span>
                            @elseif($order->payment_method == 'card')
                                <span class="badge bg-primary">Card</span>
                            @else
                                <span class="badge bg-info">Mobile Banking</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No orders found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
</div>
@endsection