@extends('layouts.main')

@section('title', 'Settings')
@section('page_title', 'System Settings')

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Settings</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">System Name</label>
                        <input type="text" name="system_name" class="form-control" value="{{ $settings['system_name'] }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">University Name</label>
                        <input type="text" name="university_name" class="form-control" value="{{ $settings['university_name'] }}" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $settings['address'] }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Currency</label>
                        <input type="text" name="currency" class="form-control" value="{{ $settings['currency'] }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tax Percentage (%)</label>
                        <input type="number" name="tax_percent" class="form-control" value="{{ $settings['tax_percent'] }}" step="0.01" min="0" max="100" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Receipt Footer Text</label>
                <textarea name="receipt_footer" class="form-control" rows="2">{{ $settings['receipt_footer'] }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Save Settings</button>
        </form>
    </div>
</div>
@endsection