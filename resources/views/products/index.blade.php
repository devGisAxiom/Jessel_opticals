@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Products</h6>
                    </div>
                    <div class="col-6 text-end">
                        <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="toggleFilters()">
                            <i class="fas fa-filter"></i> Show Filters
                        </button>
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Product
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <!-- Search and Filter Form -->
                <div class="p-4">
                    <!-- Filter Form -->
                    <div id="filterForm" style="display: none;">
                        <form method="GET" action="{{ route('products.index') }}" id="filterFormElement">
                            <!-- First Row: Search, Category, Status, Buttons -->
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select name="category_id" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times"></i> Clear
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stock</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                        <div>
                                            @if($product->primaryImage)
                                                <img src="{{ $product->primaryImage->image_url }}" 
                                                     class="product-image me-3" 
                                                     alt="{{ $product->name }}"
                                                     onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="product-image-fallback me-3" style="display: none;">
                                                    <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                                </div>
                                            @else
                                                <div class="product-image-fallback me-3">
                                                    <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $product->name }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $product->model_number }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $product->category->name }}</p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-success">₹{{ number_format($product->selling_price, 2) }}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">
                                        @if($product->isLowStock())
                                            <span class="badge badge-sm bg-gradient-danger">{{ $product->current_stock }}</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-success">{{ $product->current_stock }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    @if($product->status === 'active')
                                        <span class="badge badge-sm bg-gradient-success">Active</span>
                                    @else
                                        <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="View product">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger font-weight-bold text-xs" onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="text-muted">No products found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center py-3">
                    {{ $products->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@stack('dashboard')
<script>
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
    const hasFilters = urlParams.get('search') || urlParams.get('category_id') || urlParams.get('status');
    
    if (hasFilters) {
        document.getElementById('filterForm').style.display = 'block';
        document.querySelector('button[onclick="toggleFilters()"]').innerHTML = '<i class="fas fa-filter"></i> Hide Filters';
    }
});
</script>
