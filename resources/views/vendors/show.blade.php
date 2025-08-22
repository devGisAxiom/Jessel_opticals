@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Vendor Details</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Vendor
                        </a>
                        <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Vendor Information -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-3">Vendor Information</h6>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Name:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $vendor->name }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Email:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <a href="mailto:{{ $vendor->email }}" class="text-primary">{{ $vendor->email }}</a>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Phone:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <a href="tel:{{ $vendor->phone }}" class="text-primary">{{ $vendor->phone }}</a>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Address:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <p class="text-sm">{{ $vendor->address }}</p>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Status:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($vendor->status === 'active')
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Total Purchases:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge badge-sm bg-gradient-info">{{ $vendor->purchases->count() }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $vendor->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Last Updated:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $vendor->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Statistics -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Purchase Statistics</h6>
                            </div>
                            <div class="card-body">
                                @if($vendor->purchases->count() > 0)
                                    @php
                                        $totalAmount = $vendor->purchases->sum('total_amount');
                                        $pendingPurchases = $vendor->purchases->where('status', 'pending')->count();
                                        $receivedPurchases = $vendor->purchases->where('status', 'received')->count();
                                    @endphp
                                    
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card bg-gradient-info">
                                                <div class="card-body p-3">
                                                    <div class="row">
                                                        <div class="col-8">
                                                            <div class="numbers">
                                                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-white">Total Amount</p>
                                                                <h5 class="font-weight-bolder text-white mb-0">₹{{ number_format($totalAmount, 2) }}</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-4 text-end">
                                                            <div class="icon icon-shape bg-white shadow text-center border-radius-md">
                                                                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-gradient-success">
                                                <div class="card-body p-3">
                                                    <div class="row">
                                                        <div class="col-8">
                                                            <div class="numbers">
                                                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-white">Received</p>
                                                                <h5 class="font-weight-bolder text-white mb-0">{{ $receivedPurchases }}</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-4 text-end">
                                                            <div class="icon icon-shape bg-white shadow text-center border-radius-md">
                                                                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <div class="card bg-gradient-warning">
                                                <div class="card-body p-3">
                                                    <div class="row">
                                                        <div class="col-8">
                                                            <div class="numbers">
                                                                <p class="text-sm mb-0 text-capitalize font-weight-bold text-white">Pending</p>
                                                                <h5 class="font-weight-bolder text-white mb-0">{{ $pendingPurchases }}</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-4 text-end">
                                                            <div class="icon icon-shape bg-white shadow text-center border-radius-md">
                                                                <i class="ni ni-time-alarm text-lg opacity-10" aria-hidden="true"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-muted text-center">No purchase statistics available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Purchases -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Recent Purchases</h6>
                            </div>
                            <div class="card-body">
                                @if($vendor->purchases->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Product</th>
                                                    <th>Quantity</th>
                                                    <th>Buying Price</th>
                                                    <th>Total Amount</th>
                                                    <th>Status</th>
                                                    <th>Ordered By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($vendor->purchases->take(10) as $purchase)
                                                    <tr>
                                                        <td>{{ $purchase->order_date->format('M d, Y') }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if($purchase->product->primaryImage)
                                                                    <img src="{{ $purchase->product->primaryImage->image_url }}" class="avatar avatar-sm me-2" alt="{{ $purchase->product->name }}">
                                                                @else
                                                                    <div class="avatar avatar-sm bg-gradient-secondary me-2">
                                                                        <i class="ni ni-box-2"></i>
                                                                    </div>
                                                                @endif
                                                                <span>{{ $purchase->product->name }}</span>
                                                            </div>
                                                        </td>
                                                        <td>{{ $purchase->quantity }}</td>
                                                                                        <td>₹{{ number_format($purchase->buying_price, 2) }}</td>
                                <td>₹{{ number_format($purchase->total_amount, 2) }}</td>
                                                        <td>
                                                            @if($purchase->status === 'received')
                                                                <span class="badge badge-sm bg-gradient-success">Received</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $purchase->user->name }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @if($vendor->purchases->count() > 10)
                                        <div class="text-center mt-3">
                                            <p class="text-muted">Showing first 10 purchases.</p>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-muted text-center">No purchases found for this vendor</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
