@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Purchase Order Details</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-primary btn-sm">Edit</a>
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Purchase Information</h6>
                        <p><strong>Purchase Date:</strong> {{ $purchase->purchase_date->format('M d, Y') }}</p>
                        <p><strong>Status:</strong> 
                            @if($purchase->status === 'received')
                                <span class="badge badge-sm bg-gradient-success">Received</span>
                            @else
                                <span class="badge badge-sm bg-gradient-warning">Pending</span>
                            @endif
                        </p>
                        <p><strong>Quantity:</strong> {{ $purchase->quantity }}</p>
                                    <p><strong>Buying Price:</strong> ₹{{ number_format($purchase->buying_price, 2) }}</p>
            <p><strong>Total Amount:</strong> ₹{{ number_format($purchase->total_amount, 2) }}</p>
                        <p><strong>Ordered By:</strong> {{ $purchase->user->name }}</p>
                        @if($purchase->notes)
                            <p><strong>Notes:</strong> {{ $purchase->notes }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>Product Information</h6>
                        <p><strong>Product:</strong> {{ $purchase->product->name }}</p>
                        <p><strong>Model:</strong> {{ $purchase->product->model_number }}</p>
                        <p><strong>Current Stock:</strong> {{ $purchase->product->current_stock }}</p>
                        <p><strong>Selling Price:</strong> ₹{{ number_format($purchase->product->selling_price, 2) }}</p>
                        
                        <h6 class="mt-4">Vendor Information</h6>
                        <p><strong>Vendor:</strong> {{ $purchase->vendor->name }}</p>
                        <p><strong>Email:</strong> {{ $purchase->vendor->email }}</p>
                        <p><strong>Phone:</strong> {{ $purchase->vendor->phone }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
