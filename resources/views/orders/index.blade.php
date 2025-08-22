@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Customer Orders</h6>
                    </div>
                    <div class="col-6 text-end">
                        <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="toggleFilters()">
                            <i class="fas fa-filter"></i> Show Filters
                        </button>
                        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Order
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <!-- Search and Filter Form -->
                <div class="p-4">
                    <!-- Filter Form -->
                    <div id="filterForm" style="display: none;">
                        <form method="GET" action="{{ route('orders.index') }}" id="filterFormElement">
                            <!-- First Row: Search, Status, Payment Status, Buttons -->
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control" placeholder="Search customer/product..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="">All Order Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="payment_status" class="form-control">
                                        <option value="">All Payment Status</option>
                                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times"></i> Clear
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Second Row: Date Range and Quick Buttons -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="date" name="date_from" class="form-control" placeholder="From Date" value="{{ request('date_from') }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="date" name="date_to" class="form-control" placeholder="To Date" value="{{ request('date_to') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('today')">Today</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('yesterday')">Yesterday</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('last7days')">Last 7 Days</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('last30days')">Last 30 Days</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('thismonth')">This Month</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order #</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Customer</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Items</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Amount</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Payment Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $order->order_number }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $order->items->count() }} items</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-secondary mb-0">{{ $order->customer_phone }}</p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-info">{{ $order->items->count() }}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-success">₹{{ number_format($order->total_amount, 2) }}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    @if($order->payment_status === 'paid')
                                        <span class="badge badge-sm bg-gradient-success">Paid</span>
                                    @elseif($order->payment_status === 'partial')
                                        <span class="badge badge-sm bg-gradient-warning">Partial</span>
                                    @else
                                        <span class="badge badge-sm bg-gradient-danger">Pending</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center text-sm">
                                    @if($order->order_status === 'completed')
                                        <span class="badge badge-sm bg-gradient-success">Completed</span>
                                    @elseif($order->order_status === 'pending')
                                        <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                    @else
                                        <span class="badge badge-sm bg-gradient-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">{{ $order->order_date->format('M d, Y') }}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="View order">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit order">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger font-weight-bold text-xs" onclick="return confirm('Are you sure you want to delete this order?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted">No orders found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} results
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center py-3">
                    {{ $orders->appends(request()->query())->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@stack('dashboard')
<script>
function setDateRange(range) {
    const today = new Date();
    let startDate, endDate;
    
    switch(range) {
        case 'today':
            startDate = today.toISOString().split('T')[0];
            endDate = today.toISOString().split('T')[0];
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);
            startDate = yesterday.toISOString().split('T')[0];
            endDate = yesterday.toISOString().split('T')[0];
            break;
        case 'last7days':
            const last7Days = new Date(today);
            last7Days.setDate(today.getDate() - 6);
            startDate = last7Days.toISOString().split('T')[0];
            endDate = today.toISOString().split('T')[0];
            break;
        case 'last30days':
            const last30Days = new Date(today);
            last30Days.setDate(today.getDate() - 29);
            startDate = last30Days.toISOString().split('T')[0];
            endDate = today.toISOString().split('T')[0];
            break;
        case 'thismonth':
            startDate = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
            endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
            break;
    }
    
    document.querySelector('input[name="date_from"]').value = startDate;
    document.querySelector('input[name="date_to"]').value = endDate;
}

function toggleFilters() {
    const filterForm = document.getElementById('filterForm');
    const toggleBtn = document.querySelector('button[onclick="toggleFilters()"]');
    
    if (filterForm.style.display === 'none') {
        filterForm.style.display = 'block';
        toggleBtn.innerHTML = '<i class="fas fa-filter"></i> Hide Filters';
    } else {
        filterForm.style.display = 'none';
        toggleBtn.innerHTML = '<i class="fas fa-filter"></i> Show Filters';
    }
}

// Show filters by default if there are any active filters
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const hasFilters = urlParams.get('search') || urlParams.get('status') || urlParams.get('payment_status') || urlParams.get('date_from') || urlParams.get('date_to');
    
    if (hasFilters) {
        document.getElementById('filterForm').style.display = 'block';
        document.querySelector('button[onclick="toggleFilters()"]').innerHTML = '<i class="fas fa-filter"></i> Hide Filters';
    }
});
</script>
