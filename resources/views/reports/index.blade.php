@extends('layouts.main')

@section('title', 'Reports')
@section('page_title', 'Sales Reports')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Report Type</label>
                <select name="type" class="form-control" id="reportType">
                    <option value="daily" {{ $type == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="monthly" {{ $type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="range" {{ $type == 'range' ? 'selected' : '' }}>Date Range</option>
                </select>
            </div>
            <div class="col-md-3" id="startDateField">
                <label class="form-label" id="startLabel">Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-3" id="endDateField" style="display: none;">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">Generate Report</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6 class="card-title">Total Sales</h6>
                <h2 class="mb-0">৳ {{ number_format($totalSales, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6 class="card-title">Total Orders</h6>
                <h2 class="mb-0">{{ $totalOrders }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Sales Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Date</th>
                        <th>Cashier</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->invoice_number }}</td>
                        <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>৳ {{ number_format($order->total, 2) }}</td>
                        <td>{{ ucfirst($order->payment_method) }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No orders found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('reportType').addEventListener('change', function() {
    const endDateField = document.getElementById('endDateField');
    const startLabel = document.getElementById('startLabel');
    const startInput = document.querySelector('input[name="start_date"]');
    if (this.value === 'range') {
        endDateField.style.display = 'block';
        startLabel.textContent = 'Start Date';
        startInput.type = 'date';
    } else if (this.value === 'monthly') {
        endDateField.style.display = 'none';
        startLabel.textContent = 'Month';
        startInput.type = 'month';
    } else {
        endDateField.style.display = 'none';
        startLabel.textContent = 'Date';
        startInput.type = 'date';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const type = document.getElementById('reportType').value;
    const endDateField = document.getElementById('endDateField');
    const startLabel = document.getElementById('startLabel');
    const startInput = document.querySelector('input[name="start_date"]');
    if (type === 'range') {
        endDateField.style.display = 'block';
    } else if (type === 'monthly') {
        startLabel.textContent = 'Month';
        startInput.type = 'month';
    }
});
</script>
@endsection