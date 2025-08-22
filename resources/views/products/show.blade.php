@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6">
                            <h6>Product Details</h6>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">
                                <i class="ni ni-ruler-pencil"></i> Edit Product
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ni ni-bold-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Product Images -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="mb-3">Product Images</h6>
                                    @if($product->images->count() > 0)
                                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach($product->images as $index => $image)
                                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                        <img src="{{ $image->image_url }}" class="d-block w-100" alt="{{ $product->name }}" style="max-height: 400px; object-fit: contain;">
                                                    </div>
                                                @endforeach
                                            </div>
                                            @if($product->images->count() > 1)
                                                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            @endif
                                        </div>
                                        
                                        <!-- Thumbnail Navigation -->
                                        @if($product->images->count() > 1)
                                            <div class="row mt-3">
                                                @foreach($product->images as $index => $image)
                                                    <div class="col-3">
                                                        <img src="{{ $image->image_url }}" class="img-thumbnail" alt="Thumbnail {{ $index + 1 }}" 
                                                             data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}" style="cursor: pointer; height: 80px; object-fit: cover;">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-center py-5">
                                            <i class="ni ni-image text-muted" style="font-size: 4rem;"></i>
                                            <p class="text-muted mt-2">No images available</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Product Information -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="mb-3">Product Information</h6>
                                    
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Name:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-sm mb-0">{{ $product->name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Model Number:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-sm mb-0">{{ $product->model_number }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Category:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-sm mb-0">{{ $product->category->name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Selling Price:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <span class="badge badge-sm bg-gradient-success">${{ number_format($product->selling_price, 2) }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Current Stock:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            @if($product->isLowStock())
                                                <span class="badge badge-sm bg-gradient-danger">{{ $product->current_stock }}</span>
                                                <small class="text-danger">Low Stock Alert!</small>
                                            @else
                                                <span class="badge badge-sm bg-gradient-success">{{ $product->current_stock }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Low Stock Threshold:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-sm mb-0">{{ $product->low_stock_threshold }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Status:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            @if($product->status === 'active')
                                                <span class="badge badge-sm bg-gradient-success">Active</span>
                                            @else
                                                <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($product->specifications)
                                        <div class="row mb-3">
                                            <div class="col-sm-4">
                                                <p class="text-xs font-weight-bold mb-0">Specifications:</p>
                                            </div>
                                            <div class="col-sm-8">
                                                <p class="text-xs text-secondary mb-0">{{ $product->specifications }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Created:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-xs text-secondary mb-0">{{ $product->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <p class="text-xs font-weight-bold mb-0">Last Updated:</p>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="text-xs text-secondary mb-0">{{ $product->updated_at->format('M d, Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders and Purchases -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6 class="mb-0">Recent Orders</h6>
                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    @if($product->orderItems->count() > 0)
                                        <div class="table-responsive p-0">
                                            <table class="table align-items-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order #</th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Customer</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($product->orderItems->take(5) as $orderItem)
                                                    <tr>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $orderItem->order->order_number }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $orderItem->order->order_date->format('M d, Y') }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs text-secondary mb-0">{{ $orderItem->order->customer_name ?: 'N/A' }}</p>
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            <span class="badge badge-sm bg-gradient-info">{{ $orderItem->quantity }}</span>
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <span class="text-secondary text-xs font-weight-bold">₹{{ number_format($orderItem->total_amount, 2) }}</span>
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            @if($orderItem->order->order_status === 'completed')
                                                                <span class="badge badge-sm bg-gradient-success">Completed</span>
                                                            @elseif($orderItem->order->order_status === 'pending')
                                                                <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                                            @elseif($orderItem->order->order_status === 'processing')
                                                                <span class="badge badge-sm bg-gradient-info">Processing</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-secondary">{{ ucfirst($orderItem->order->order_status) }}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-muted text-center py-3">No orders found for this product.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6 class="mb-0">Recent Purchases</h6>
                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    @if($product->purchases->count() > 0)
                                        <div class="table-responsive p-0">
                                            <table class="table align-items-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vendor</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($product->purchases->take(5) as $purchase)
                                                    <tr>
                                                        <td>
                                                            <p class="text-xs font-weight-bold mb-0">{{ $purchase->purchase_date ? $purchase->purchase_date->format('M d, Y') : 'N/A' }}</p>
                                                        </td>
                                                        <td>
                                                            <p class="text-xs text-secondary mb-0">{{ $purchase->vendor->name }}</p>
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            <span class="badge badge-sm bg-gradient-info">{{ $purchase->quantity }}</span>
                                                        </td>
                                                        <td class="align-middle text-center">
                                                            <span class="text-secondary text-xs font-weight-bold">${{ number_format($purchase->total_amount, 2) }}</span>
                                                        </td>
                                                        <td class="align-middle text-center text-sm">
                                                            @if($purchase->status === 'received')
                                                                <span class="badge badge-sm bg-gradient-success">Received</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-muted text-center py-3">No purchases found for this product.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
