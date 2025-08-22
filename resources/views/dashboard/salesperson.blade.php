@extends('layouts.user_type.auth')

@php
use App\Models\Product;
@endphp

@section('content')
<style>
    .dashboard-table {
        font-size: 0.875rem;
    }
    .dashboard-table th {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0.75rem 0.5rem;
        background: linear-gradient(310deg, #f8f9fa, #e9ecef);
        border: none;
        color: #495057;
    }
    .dashboard-table td {
        padding: 0.75rem 0.5rem;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }
    .dashboard-table .table-responsive {
        max-height: 400px;
        overflow-y: auto;
        border-radius: 0.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .dashboard-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .dashboard-table tbody tr[onclick]:hover {
        background-color: #e3f2fd;
        cursor: pointer;
    }
    .product-name {
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-weight: 500;
    }
    .customer-name {
        max-width: 140px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-weight: 500;
    }
    .order-number {
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #2152ff;
    }
    .product-image {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 2px solid #e9ecef;
    }
    .metric-card {
        transition: transform 0.2s ease;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    .sales-chart-container {
        background: linear-gradient(310deg, #2152ff, #21d4fd);
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
</style>

<div class="row">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card metric-card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Available Products</p>
                            <h5 class="font-weight-bolder mb-0">
                                {{ $total_products }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                            <i class="ni ni-box-2 text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                        <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card metric-card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Orders</p>
                            <h5 class="font-weight-bolder mb-0">
                                {{ $my_orders }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                            <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                        <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card metric-card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">This Month Sales</p>
                            <h5 class="font-weight-bolder mb-0">
                                ₹{{ number_format($monthly_revenue, 0) }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                            <i class="fas fa-rupee-sign text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card metric-card">
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-8">
                        <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Sales</p>
                            <h5 class="font-weight-bolder mb-0">
                                ₹{{ number_format($total_revenue, 0) }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                            <i class="fas fa-chart-line text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sales Trend Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card sales-chart-container">
            <div class="card-body p-0">
                <div class="row text-white">
                    <div class="col-lg-8">
                        <h5 class="text-white font-weight-bolder mb-3">Sales Trend - Last 12 Months</h5>
                        <div class="chart">
                            <canvas id="salesTrendChart" height="200"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex align-items-center">
                        <div class="text-center w-100">
                            <h6 class="text-white opacity-8 mb-2">Total Sales</h6>
                            <h3 class="text-white font-weight-bolder mb-3">₹{{ number_format($total_revenue, 2) }}</h3>
                            <h6 class="text-white opacity-8 mb-2">This Month</h6>
                            <h4 class="text-white font-weight-bold">₹{{ number_format($monthly_revenue, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Recent Orders</h6>
                    <p class="text-sm mb-0 text-muted">Latest 10 orders in the system</p>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-eye me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-3">
                @if($recent_orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0 dashboard-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                <tr style="cursor: pointer;" onclick="window.location.href='{{ route('orders.show', $order) }}'">
                                    <td class="order-number">{{ $order->order_number }}</td>
                                    <td class="customer-name">{{ $order->customer_name ?: 'N/A' }}</td>
                                    <td class="item-count">
                                        <span class="badge badge-sm bg-gradient-info">{{ $order->items->count() }} items</span>
                                    </td>
                                    <td class="font-weight-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @if($order->order_status === 'completed')
                                            <span class="badge badge-sm bg-gradient-success">Completed</span>
                                        @elseif($order->order_status === 'pending')
                                            <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                        @elseif($order->order_status === 'processing')
                                            <span class="badge badge-sm bg-gradient-info">Processing</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">{{ ucfirst($order->order_status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $order->order_date->format('M d, Y') }}
                                        <i class="fas fa-external-link-alt text-muted ms-1" style="font-size: 0.75rem;"></i>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">No recent orders found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Low Stock Items</h6>
                    <p class="text-sm mb-0 text-muted">Products with stock ≤ 10 units</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-eye me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-3">
                @if($low_stock_items->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0 dashboard-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($low_stock_items as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->primaryImage)
                                                <img src="{{ $product->primaryImage->image_url }}" class="product-image me-3" alt="{{ $product->name }}">
                                            @else
                                                <div class="product-image me-3 d-flex align-items-center justify-content-center bg-light">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div class="product-name">{{ $product->name }}</div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>
                                        @if($product->current_stock > 10)
                                            <span class="badge badge-sm bg-gradient-success">{{ $product->current_stock }} ITEMS</span>
                                        @elseif($product->current_stock > 0)
                                            <span class="badge badge-sm bg-gradient-warning">{{ $product->current_stock }} ITEMS</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-danger">0 ITEMS</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">All products have sufficient stock!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-3 text-center">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg w-100">
                            <i class="ni ni-box-2 me-2"></i> Browse Products
                        </a>
                    </div>
                    <div class="col-md-4 mb-3 text-center">
                        <a href="{{ route('orders.create') }}" class="btn btn-success btn-lg w-100">
                            <i class="ni ni-cart me-2"></i> New Order
                        </a>
                    </div>
                    <div class="col-md-4 mb-3 text-center">
                        <a href="{{ route('comparison.index') }}" class="btn btn-info btn-lg w-100">
                            <i class="ni ni-image me-2"></i> Fit Comparison
                        </a>
                    </div>
                    <div class="col-md-4 mb-3 text-center">
                                    <button id="installPWA" class="btn btn-warning btn-lg w-100" style="display: none;">
                <i class="fas fa-download me-2"></i> Install App
            </button>
                    </div>
                    <div class="col-md-4 mb-3 text-center">
                        <button type="button" class="btn btn-outline-info btn-lg w-100" data-bs-toggle="modal" data-bs-target="#pwaInstallGuide" style="display: none;">
                            <i class="fas fa-question-circle me-2"></i> How to Install
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('dashboard')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Trend Chart
    const ctx = document.getElementById('salesTrendChart').getContext('2d');
    
    const salesData = @json($sales_trend_data);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesData.months,
            datasets: [
                {
                    label: 'Revenue (₹)',
                    data: salesData.revenues,
                    borderColor: '#ffffff',
                    backgroundColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    yAxisID: 'y'
                },
                {
                    label: 'Orders',
                    data: salesData.order_counts,
                    borderColor: 'rgba(255, 255, 255, 0.8)',
                    backgroundColor: 'rgba(255, 255, 255, 0.05)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(255, 255, 255, 0.8)',
                    pointBorderColor: 'rgba(255, 255, 255, 0.8)',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: '#ffffff',
                        font: {
                            size: 12,
                            weight: 'bold'
                        },
                        usePointStyle: true,
                        padding: 20
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#ffffff',
                    borderWidth: 1,
                                            callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return 'Revenue: ₹' + new Intl.NumberFormat('en-IN').format(context.parsed.y);
                                } else {
                                    return 'Orders: ' + context.parsed.y;
                                }
                            }
                        }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#ffffff',
                        font: {
                            size: 11,
                            weight: 'bold'
                        }
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: {
                        color: 'rgba(255, 255, 255, 0.2)',
                        borderDash: [5, 5]
                    },
                    ticks: {
                        color: '#ffffff',
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return '₹' + new Intl.NumberFormat('en-IN', {
                                notation: 'compact',
                                compactDisplay: 'short'
                            }).format(value);
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        color: '#ffffff',
                        font: {
                            size: 11
                        }
                    }
                }
            },
            elements: {
                point: {
                    hoverBackgroundColor: '#ffffff'
                }
            }
        }
    });
});
</script>
@endpush
