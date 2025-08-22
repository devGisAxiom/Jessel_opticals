@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Order Details - {{ $order->order_number }}</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Order Information</h6>
                        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                        <p><strong>Order Date:</strong> {{ $order->order_date->format('M d, Y H:i') }}</p>
                        <p><strong>Order Status:</strong> 
                            @if($order->order_status === 'completed')
                                <span class="badge badge-sm bg-gradient-success">Completed</span>
                            @elseif($order->order_status === 'pending')
                                <span class="badge badge-sm bg-gradient-warning">Pending</span>
                            @else
                                <span class="badge badge-sm bg-gradient-danger">Cancelled</span>
                            @endif
                        </p>
                        <p><strong>Payment Status:</strong> 
                            @if($order->payment_status === 'paid')
                                <span class="badge badge-sm bg-gradient-success">Paid</span>
                            @elseif($order->payment_status === 'partial')
                                <span class="badge badge-sm bg-gradient-warning">Partial</span>
                            @else
                                <span class="badge badge-sm bg-gradient-danger">Pending</span>
                            @endif
                        </p>
                        <p><strong>Subtotal:</strong> ₹{{ number_format($order->subtotal, 2) }}</p>
                        @if($order->discount > 0)
                            <p><strong>Discount:</strong> ₹{{ number_format($order->discount, 2) }}</p>
                        @endif
                        <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
                        <p><strong>Ordered By:</strong> {{ $order->user->name }}</p>
                        @if($order->notes)
                            <p><strong>Notes:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                        @if($order->customer_email)
                            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                        @endif
                        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6>Order Items ({{ $order->items->count() }} items)</h6>
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unit Price</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div>
                                                    @if($item->product->primaryImage)
                                                        <img src="{{ $item->product->primaryImage->image_url }}" class="avatar avatar-sm me-3" alt="{{ $item->product->name }}">
                                                    @else
                                                        <div class="avatar avatar-sm bg-gradient-secondary me-3">
                                                            <i class="fas fa-box"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ $item->product->name }}</h6>
                                                    <p class="text-xs text-secondary mb-0">{{ $item->product->model_number }} - {{ $item->product->category->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            <span class="badge badge-sm bg-gradient-info">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            <span class="text-secondary text-xs font-weight-bold">₹{{ number_format($item->unit_price, 2) }}</span>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            <span class="text-secondary text-xs font-weight-bold">₹{{ number_format($item->total_amount, 2) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
