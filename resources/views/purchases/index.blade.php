@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Purchase Orders</h6>
                    </div>
                    <div class="col-6 text-end">
                        <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="toggleFilters()">
                            <i class="fas fa-filter"></i> Show Filters
                        </button>
                        <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Purchase
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <!-- Search and Filter Form -->
                <div class="p-4">
                    <!-- Filter Form -->
                    <div id="filterForm" style="display: none;">
                        <form method="GET" action="{{ route('purchases.index') }}" id="filterFormElement">
                            <!-- First Row: Search, Status, Vendor, Buttons -->
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" placeholder="Search products/vendors..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Received</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="vendor_id" class="form-control">
                                        <option value="">All Vendors</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                                {{ $vendor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm">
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

                <!-- Purchases Table -->
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Purchase</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vendor</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Amount</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $purchase)
                            <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                        <div>
                                            @if($purchase->product->primaryImage)
                                                <img src="{{ $purchase->product->primaryImage->image_url }}" class="avatar avatar-sm me-3" alt="{{ $purchase->product->name }}">
                                            @else
                                                <div class="avatar avatar-sm bg-gradient-secondary me-3">
                                                    <i class="ni ni-box-2"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $purchase->product->name }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $purchase->product->model_number }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $purchase->vendor->name }}</p>
                                    <p class="text-xs text-secondary mb-0">{{ $purchase->vendor->email }}</p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-info">{{ $purchase->quantity }}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-success">₹{{ number_format($purchase->total_amount, 2) }}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    @if($purchase->status === 'received')
                                        <span class="badge badge-sm bg-gradient-success">Received</span>
                                    @else
                                        <span class="badge badge-sm bg-gradient-warning">Pending</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">{{ $purchase->purchase_date->format('M d, Y') }}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="View purchase">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit purchase">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($purchase->status === 'pending')
                                        <button type="button" class="btn btn-link text-success font-weight-bold text-xs" onclick="markAsReceived({{ $purchase->id }})" data-toggle="tooltip" data-original-title="Mark as received">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-link text-warning font-weight-bold text-xs" onclick="markAsPending({{ $purchase->id }})" data-toggle="tooltip" data-original-title="Mark as pending">
                                            <i class="fas fa-clock"></i>
                                        </button>
                                    @endif
                                    <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger font-weight-bold text-xs" onclick="return confirm('Are you sure you want to delete this purchase?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <p class="text-muted">No purchases found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of {{ $purchases->total() }} results
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center py-3">
                    {{ $purchases->appends(request()->query())->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@stack('dashboard')
<script>
function markAsReceived(purchaseId) {
    if (confirm('Are you sure you want to mark this purchase as received? This will increase the product stock.')) {
        fetch(`/purchases/${purchaseId}/mark-received`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the purchase status.');
        });
    }
}

function markAsPending(purchaseId) {
    if (confirm('Are you sure you want to mark this purchase as pending? This will decrease the product stock.')) {
        fetch(`/purchases/${purchaseId}/mark-pending`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the purchase status.');
        });
    }
}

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
    const hasFilters = urlParams.get('search') || urlParams.get('status') || urlParams.get('vendor_id') || urlParams.get('date_from') || urlParams.get('date_to');
    
    if (hasFilters) {
        document.getElementById('filterForm').style.display = 'block';
        document.querySelector('button[onclick="toggleFilters()"]').innerHTML = '<i class="fas fa-filter"></i> Hide Filters';
    }
});
</script>
