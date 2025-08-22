@extends('layouts.user_type.auth')

@section('content')
<style>
.custom-select-container {
    position: relative;
    width: 100%;
}

.custom-select-input {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d2d6da;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    background-color: #fff;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.custom-select-input:focus {
    outline: none;
    border-color: #5e72e4;
    box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
}

.custom-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #d2d6da;
    border-radius: 0.5rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    z-index: 1000;
    max-height: 200px;
    overflow-y: auto;
    display: none;
}

.custom-select-option {
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
    transition: background-color 0.15s ease-in-out;
}

.custom-select-option:hover {
    background-color: #f8f9fa;
}

.custom-select-option.selected {
    background-color: #5e72e4;
    color: white;
}

.selected-item {
    display: inline-flex;
    align-items: center;
    background: #5e72e4;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 1rem;
    margin: 0.25rem 0.25rem 0.25rem 0;
    font-size: 0.75rem;
    max-width: 400px;
    min-width: 300px;
}

.selected-item .remove-btn {
    background: none;
    border: none;
    color: white;
    margin-left: 0.5rem;
    cursor: pointer;
    font-size: 0.875rem;
    padding: 0;
    line-height: 1;
}

.selected-item .remove-btn:hover {
    opacity: 0.8;
}

.selected-items-container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    min-height: 2.5rem;
    padding: 0.25rem 0.5rem;
    border: 1px solid #d2d6da;
    border-radius: 0.5rem;
    background-color: #fff;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.selected-items-container:focus-within {
    border-color: #5e72e4;
    box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
}

.search-input {
    border: none;
    outline: none;
    flex: 1;
    min-width: 120px;
    font-size: 0.875rem;
    background: transparent;
}

.placeholder {
    color: #6c757d;
    font-style: italic;
}
</style>

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Add New Purchase Order</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('purchases.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group">
                                <label for="product_search" class="form-control-label">Product</label>
                                <div class="d-flex gap-2 mb-2">
                                    <div class="custom-select-container flex-grow-1">
                                        <div class="selected-items-container" id="selected-items-container">
                                            <input type="text" class="search-input" id="product_search" placeholder="Search products..." autocomplete="off">
                                            <input type="hidden" id="product_id" name="product_id" value="{{ old('product_id') }}" required>
                                        </div>
                                        <div class="custom-select-dropdown" id="product-dropdown">
                                            @foreach($products as $product)
                                                <div class="custom-select-option" data-value="{{ $product->id }}" data-text="{{ $product->name }} ({{ $product->model_number }}) - Stock: {{ $product->current_stock }}">
                                                    <strong>{{ $product->name }}</strong><br>
                                                    <small class="text-muted">{{ $product->model_number }} - Stock: {{ $product->current_stock }}</small>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @error('product_id')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="form-control-label">&nbsp;</label>
                                <button type="button" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#quickAddProductModal">
                                    <i class="fas fa-plus me-1"></i> Quick Add
                                </button>
                            </div>
                        </div>
                        
                        <!-- Recent Purchase History -->
                        <div class="col-12 mt-3" id="recent-purchases-section" style="display: none;">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6 class="mb-0">
                                        <i class="fas fa-history me-2"></i>Recent Purchase History
                                    </h6>
                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    <div id="recent-purchases-content">
                                        <!-- Content will be loaded dynamically -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                                        <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_date" class="form-control-label">Purchase Date</label>
                                <input class="form-control" type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                                @error('purchase_date')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity" class="form-control-label">Quantity</label>
                                <input class="form-control" type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                                @error('quantity')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="buying_price" class="form-control-label">Buying Price</label>
                                <input class="form-control" type="number" step="0.01" id="buying_price" name="buying_price" value="{{ old('buying_price') }}" min="0" required>
                                @error('buying_price')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="selling_price" class="form-control-label">Selling Price</label>
                                <input class="form-control" type="number" step="0.01" id="selling_price" name="selling_price" value="{{ old('selling_price') }}" min="0" required>
                                @error('selling_price')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                The selling price will update the product's selling price when the purchase is marked as received.
                            </small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vendor_id" class="form-control-label">Vendor</label>
                                <select class="form-control" id="vendor_id" name="vendor_id" required>
                                    <option value="">Select Vendor</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }} - {{ $vendor->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-control-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="received" {{ old('status') == 'received' ? 'selected' : '' }}>Received</option>
                                </select>
                                <small class="form-text text-muted">Select 'Received' if the stock has already been received and should be added to inventory.</small>
                                @error('status')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes" class="form-control-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Create Purchase Order</button>
                            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('product_search');
    const dropdown = document.getElementById('product-dropdown');
    const selectedContainer = document.getElementById('selected-items-container');
    const hiddenInput = document.getElementById('product_id');
    const options = dropdown.querySelectorAll('.custom-select-option');
    
    let selectedProduct = null;
    
    // Show dropdown on focus
    searchInput.addEventListener('focus', function() {
        dropdown.style.display = 'block';
        filterOptions();
    });
    
    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!selectedContainer.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        filterOptions();
        dropdown.style.display = 'block';
    });
    
    // Filter options based on search
    function filterOptions() {
        const searchTerm = searchInput.value.toLowerCase();
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
    }
    
    // Select option
    options.forEach(option => {
        option.addEventListener('click', function() {
            const value = this.dataset.value;
            const text = this.dataset.text;
            
            // Clear previous selection
            clearSelection();
            
            // Add selected item
            selectedProduct = { value: value, text: text };
            addSelectedItem(value, text);
            
            // Update hidden input
            hiddenInput.value = value;
            
            // Hide dropdown and clear search
            dropdown.style.display = 'none';
            searchInput.value = '';
            searchInput.placeholder = 'Product selected';
            
            // Load recent purchase history
            loadRecentPurchases(value);
        });
    });
    
    // Add selected item to container
    function addSelectedItem(value, text) {
        const selectedItem = document.createElement('div');
        selectedItem.className = 'selected-item';
        selectedItem.innerHTML = `
            <span>${text}</span>
            <button type="button" class="remove-btn" onclick="removeSelection()">×</button>
        `;
        
        // Insert before search input
        selectedContainer.insertBefore(selectedItem, searchInput);
    }
    
    // Clear selection
    function clearSelection() {
        const selectedItems = selectedContainer.querySelectorAll('.selected-item');
        selectedItems.forEach(item => item.remove());
        selectedProduct = null;
        hiddenInput.value = '';
        searchInput.placeholder = 'Search products...';
        
        // Hide recent purchases section
        document.getElementById('recent-purchases-section').style.display = 'none';
    }
    
    // Remove selection (global function for onclick)
    window.removeSelection = function() {
        clearSelection();
    };
    
    // Load recent purchase history for selected product
    function loadRecentPurchases(productId) {
        const recentSection = document.getElementById('recent-purchases-section');
        const recentContent = document.getElementById('recent-purchases-content');
        
        // Show loading state
        recentSection.style.display = 'block';
        recentContent.innerHTML = '<div class="text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i>Loading recent purchases...</div>';
        
        fetch(`/purchases/product/${productId}/recent`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.purchases.length > 0) {
                    let html = `
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <img src="${data.product && data.product.primary_image && data.product.primary_image.image_url ? data.product.primary_image.image_url : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjRjVGNUY1Ii8+CjxwYXRoIGQ9Ik0zMCAxNUMzMy4xNDIyIDE1IDM1IDE2Ljg1NzkgMzUgMjBDMzUgMjMuMTQyMiAzMy4xNDIyIDI1IDMwIDI1QzI2Ljg1NzkgMjUgMjUgMjMuMTY1NzkgMjUgMjBMMjUgMjBDMjUgMTYuODU3OSAyNi44NTc5IDE1IDMwIDE1WiIgZmlsbD0iI0NDQyIvPgo8cGF0aCBkPSJNMzAgMjdDMzMuMTQyMiAyNyAzNSAyOC44NTc5IDM1IDMxQzM1IDM0LjE0MjIgMzMuMTQyMiAzNiAzMCAzNkMyNi44NTc5IDM2IDI1IDM0LjE0MjIgMjUgMzFDMjUgMjguODU3OSAyNi44NTc5IDI3IDMwIDI3WiIgZmlsbD0iI0NDQyIvPgo8L3N2Zz4K'}" 
                                     class="avatar avatar-lg" alt="${data.product ? data.product.name : 'Product'}" 
                                     style="cursor: pointer;" 
                                     onclick="viewProductImage('${data.product && data.product.primary_image && data.product.primary_image.image_url ? data.product.primary_image.image_url : ''}', '${data.product ? data.product.name : 'Product'}')">
                            </div>
                            <div>
                                <h6 class="mb-1">${data.product ? data.product.name : 'Product'}</h6>
                                <p class="text-sm text-secondary mb-0">${data.product ? data.product.model_number : 'N/A'}</p>
                                <small class="text-muted">
                                    <i class="fas fa-search me-1"></i>Click image to view larger
                                </small>
                            </div>
                        </div>
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vendor</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Buying Price</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Selling Price</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    data.purchases.forEach(purchase => {
                        const purchaseDate = new Date(purchase.purchase_date).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric'
                        });
                        
                        html += `
                            <tr>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">${purchaseDate}</p>
                                </td>
                                <td>
                                    <p class="text-xs text-secondary mb-0">${purchase.vendor.name}</p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-info">${purchase.quantity}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">₹${parseFloat(purchase.buying_price).toFixed(2)}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">₹${parseFloat(purchase.selling_price || 0).toFixed(2)}</span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-secondary text-xs font-weight-bold">₹${parseFloat(purchase.total_amount).toFixed(2)}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    ${purchase.status === 'received' 
                                        ? '<span class="badge badge-sm bg-gradient-success">Received</span>'
                                        : '<span class="badge badge-sm bg-gradient-warning">Pending</span>'
                                    }
                                </td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Click on any price to auto-fill both price fields and vendor
                            </small>
                        </div>
                    `;
                    
                    recentContent.innerHTML = html;
                    
                    // Add click handlers to both price cells for auto-fill
                    const priceCells = recentContent.querySelectorAll('td:nth-child(4), td:nth-child(5)');
                    priceCells.forEach((cell) => {
                        cell.style.cursor = 'pointer';
                        cell.addEventListener('click', function() {
                            // Find the row index by getting the parent row
                            const row = this.closest('tr');
                            const rowIndex = Array.from(row.parentNode.children).indexOf(row);
                            
                            const purchase = data.purchases[rowIndex];
                            
                            // Auto-fill both price fields
                            if (purchase) {
                                if (purchase.buying_price) {
                                    const buyingPrice = parseFloat(purchase.buying_price);
                                    document.getElementById('buying_price').value = buyingPrice.toFixed(2);
                                }
                                
                                if (purchase.selling_price) {
                                    const sellingPrice = parseFloat(purchase.selling_price);
                                    document.getElementById('selling_price').value = sellingPrice.toFixed(2);
                                }
                                
                                // Auto-select vendor if it exists
                                if (purchase.vendor && purchase.vendor.id) {
                                    const vendorSelect = document.getElementById('vendor_id');
                                    vendorSelect.value = purchase.vendor.id;
                                }
                            }
                            
                            calculateTotal();
                        });
                    });
                    
                } else {
                    recentContent.innerHTML = '<div class="text-center py-3"><p class="text-muted mb-0">No recent purchase history found for this product.</p></div>';
                }
            })
            .catch(error => {
                console.error('Error loading recent purchases:', error);
                recentContent.innerHTML = '<div class="text-center py-3"><p class="text-danger mb-0">Error loading recent purchases.</p></div>';
            });
    }
    
    // Auto-calculate total amount
    const quantityInput = document.getElementById('quantity');
    const priceInput = document.getElementById('buying_price');
    
    function calculateTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;
        console.log('Total Amount: $' + total.toFixed(2));
    }
    
    quantityInput.addEventListener('input', calculateTotal);
    priceInput.addEventListener('input', calculateTotal);
    
    // Initialize with old value if exists
    @if(old('product_id'))
        const oldProductId = '{{ old('product_id') }}';
        const oldProductOption = Array.from(options).find(option => option.dataset.value === oldProductId);
        if (oldProductOption) {
            const value = oldProductOption.dataset.value;
            const text = oldProductOption.dataset.text;
            selectedProduct = { value: value, text: text };
            addSelectedItem(value, text);
            searchInput.placeholder = 'Product selected';
            
            // Load recent purchase history for old value
            loadRecentPurchases(value);
        }
    @endif
});
</script>

<!-- Quick Add Product Modal -->
<div class="modal fade" id="quickAddProductModal" tabindex="-1" aria-labelledby="quickAddProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickAddProductModalLabel">
                    <i class="fas fa-plus me-2"></i>Quick Add Product
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickAddProductForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_product_name" class="form-control-label">Product Name *</label>
                                <input type="text" class="form-control" id="quick_product_name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_model_number" class="form-control-label">Model Number *</label>
                                <input type="text" class="form-control" id="quick_model_number" name="model_number" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_category_id" class="form-control-label">Category *</label>
                                <select class="form-control" id="quick_category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_buying_price" class="form-control-label">Buying Price *</label>
                                <input type="number" step="0.01" class="form-control" id="quick_buying_price" name="buying_price" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_selling_price" class="form-control-label">Selling Price *</label>
                                <input type="number" step="0.01" class="form-control" id="quick_selling_price" name="selling_price" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_current_stock" class="form-control-label">Initial Stock</label>
                                <input type="number" class="form-control" id="quick_current_stock" name="current_stock" min="0" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_low_stock_threshold" class="form-control-label">Low Stock Threshold</label>
                                <input type="number" class="form-control" id="quick_low_stock_threshold" name="low_stock_threshold" min="0" value="10">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quick_status" class="form-control-label">Status</label>
                                <select class="form-control" id="quick_status" name="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="quick_description" class="form-control-label">Description</label>
                        <textarea class="form-control" id="quick_description" name="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="quickAddProduct()">
                    <i class="fas fa-plus me-1"></i>Add Product & Continue
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function quickAddProduct() {
    const form = document.getElementById('quickAddProductForm');
    const formData = new FormData(form);
    
    // Show loading state
    const submitBtn = document.querySelector('#quickAddProductModal .btn-primary');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Adding...';
    submitBtn.disabled = true;
    
    fetch('{{ route("products.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add the new product to the dropdown
            const dropdown = document.getElementById('product-dropdown');
            const newOption = document.createElement('div');
            newOption.className = 'custom-select-option';
            newOption.dataset.value = data.product.id;
            newOption.dataset.text = `${data.product.name} (${data.product.model_number}) - Stock: ${data.product.current_stock}`;
            newOption.innerHTML = `
                <strong>${data.product.name}</strong><br>
                <small class="text-muted">${data.product.model_number} - Stock: ${data.product.current_stock}</small>
            `;
            
            // Add click event to the new option
            newOption.addEventListener('click', function() {
                const value = this.dataset.value;
                const text = this.dataset.text;
                
                // Clear previous selection
                clearSelection();
                
                // Add selected item
                selectedProduct = { value: value, text: text };
                addSelectedItem(value, text);
                
                // Update hidden input
                document.getElementById('product_id').value = value;
                
                // Hide dropdown and clear search
                document.getElementById('product-dropdown').style.display = 'none';
                document.getElementById('product_search').value = '';
                document.getElementById('product_search').placeholder = 'Product selected';
            });
            
            dropdown.appendChild(newOption);
            
            // Auto-select the new product
            const value = data.product.id;
            const text = `${data.product.name} (${data.product.model_number}) - Stock: ${data.product.current_stock}`;
            
            clearSelection();
            selectedProduct = { value: value, text: text };
            addSelectedItem(value, text);
            document.getElementById('product_id').value = value;
            document.getElementById('product_search').placeholder = 'Product selected';
            
            // Auto-fill the buying price
            document.getElementById('buying_price').value = data.product.buying_price;
            
            // Close modal and show success message
            const modal = bootstrap.Modal.getInstance(document.getElementById('quickAddProductModal'));
            modal.hide();
            
            // Show success message
            showAlert('Product added successfully!', 'success');
            
            // Reset form
            form.reset();
            
        } else {
            showAlert(data.message || 'Error adding product', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error adding product. Please try again.', 'error');
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function showAlert(message, type) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Insert at the top of the form
    const form = document.querySelector('form[action="{{ route("purchases.store") }}"]');
    form.insertBefore(alertDiv, form.firstChild);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function viewProductImage(imageUrl, productName) {
    if (!imageUrl || imageUrl === '') {
        alert('No image available for this product.');
        return;
    }
    
    // Create modal if it doesn't exist
    let modal = document.getElementById('productImageModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'productImageModal';
        modal.tabIndex = '-1';
        modal.setAttribute('aria-labelledby', 'productImageModalLabel');
        modal.setAttribute('aria-hidden', 'true');
        
        modal.innerHTML = `
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="productImageModalLabel">
                            <i class="fas fa-image me-2"></i>Product Image
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalProductImage" src="" alt="" class="img-fluid rounded" style="max-height: 70vh; max-width: 100%;">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a id="downloadImageLink" href="" download class="btn btn-primary">
                            <i class="fas fa-download me-1"></i>Download
                        </a>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
    }
    
    // Update modal content
    const modalImage = document.getElementById('modalProductImage');
    const downloadLink = document.getElementById('downloadImageLink');
    const modalTitle = document.getElementById('productImageModalLabel');
    
    modalImage.src = imageUrl;
    modalImage.alt = productName;
    downloadLink.href = imageUrl;
    downloadLink.download = `${productName.replace(/[^a-zA-Z0-9]/g, '_')}.jpg`;
    modalTitle.innerHTML = `<i class="fas fa-image me-2"></i>${productName}`;
    
    // Show modal
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}
</script>
@endsection
