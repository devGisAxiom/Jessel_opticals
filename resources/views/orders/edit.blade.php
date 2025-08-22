@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Order - {{ $order->order_number }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order) }}" method="POST" id="orderForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Customer Information -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="mb-3">Customer Information</h6>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="customer_name" class="form-control-label">Customer Name *</label>
                                <input class="form-control" type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required>
                                @error('customer_name')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="customer_email" class="form-control-label">Customer Email</label>
                                <input class="form-control" type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', $order->customer_email) }}">
                                @error('customer_email')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="customer_phone" class="form-control-label">Customer Phone *</label>
                                <input class="form-control" type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}" required>
                                @error('customer_phone')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="mb-3">Order Items</h6>
                            <div id="orderItems">
                                @foreach($order->items as $index => $item)
                                <div class="order-item border rounded p-3 mb-3" data-item="{{ $index }}">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-control-label">Product *</label>
                                                <div class="position-relative">
                                                    <input type="text" class="form-control product-search" placeholder="Search products..." autocomplete="off" value="{{ $item->product->name }} ({{ $item->product->model_number }})" readonly>
                                                    <input type="hidden" class="product-id-input" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}" required>
                                                    <input type="hidden" class="product-id-input" name="items[{{ $index }}][item_id]" value="{{ $item->id }}">
                                                    <div class="product-search-results" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; max-height: 200px; overflow-y: auto; z-index: 1000;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="form-control-label">Quantity *</label>
                                                <input class="form-control quantity-input" type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="form-control-label">Unit Price *</label>
                                                <input class="form-control price-input" type="number" step="0.01" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="form-control-label">Total</label>
                                                <input class="form-control item-total" type="text" value="₹{{ number_format($item->total_amount, 2) }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="form-control-label">&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-sm remove-item" {{ $order->items->count() == 1 ? 'disabled' : '' }}>Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-info btn-sm" id="addItem">
                                <i class="fas fa-plus"></i> Add Another Product
                            </button>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="mb-3">Order Summary</h6>
                            <div class="row">
                                <div class="col-md-6 offset-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <strong>Subtotal:</strong>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <span id="subtotal">₹{{ number_format($order->subtotal, 2) }}</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <strong>Discount:</strong>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <input type="number" step="0.01" name="discount" value="{{ $order->discount }}" min="0" class="form-control form-control-sm" id="discountInput">
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-6">
                                                    <strong>Total Amount:</strong>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <span id="totalAmount">₹{{ number_format($order->total_amount, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="order_status" class="form-control-label">Order Status *</label>
                                <select class="form-control" id="order_status" name="order_status" required>
                                    <option value="pending" {{ old('order_status', $order->order_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ old('order_status', $order->order_status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('order_status', $order->order_status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <small class="form-text text-muted">Select 'Completed' if the order has been fulfilled and stock should be deducted.</small>
                                @error('order_status')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_status" class="form-control-label">Payment Status *</label>
                                <select class="form-control" id="payment_status" name="payment_status" required>
                                    <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="partial" {{ old('payment_status', $order->payment_status) == 'partial' ? 'selected' : '' }}>Partial</option>
                                </select>
                                @error('payment_status')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes" class="form-control-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                                @error('notes')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Update Order</button>
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let itemCount = {{ $order->items->count() }};

document.getElementById('addItem').addEventListener('click', function() {
    const orderItems = document.getElementById('orderItems');
    const newItem = document.querySelector('.order-item').cloneNode(true);
    
    // Update the item index
    newItem.dataset.item = itemCount;
    newItem.querySelector('.product-search').name = `items[${itemCount}][product_search]`;
    newItem.querySelector('.product-id-input').name = `items[${itemCount}][product_id]`;
    newItem.querySelector('.quantity-input').name = `items[${itemCount}][quantity]`;
    newItem.querySelector('.price-input').name = `items[${itemCount}][unit_price]`;
    
    // Reset values
    newItem.querySelector('.product-search').value = '';
    newItem.querySelector('.product-id-input').value = '';
    newItem.querySelector('.quantity-input').value = '1';
    newItem.querySelector('.price-input').value = '';
    newItem.querySelector('.item-total').value = '';
    
    // Show remove button
    newItem.querySelector('.remove-item').style.display = 'block';
    newItem.querySelector('.remove-item').disabled = false;
    
    orderItems.appendChild(newItem);
    itemCount++;
    
    // Add event listeners to new item
    addItemEventListeners(newItem);
});

// Add event listeners to all existing items
document.querySelectorAll('.order-item').forEach(addItemEventListeners);

function addItemEventListeners(item) {
    const productSearch = item.querySelector('.product-search');
    const productIdInput = item.querySelector('.product-id-input');
    const quantityInput = item.querySelector('.quantity-input');
    const priceInput = item.querySelector('.price-input');
    const totalInput = item.querySelector('.item-total');
    const removeBtn = item.querySelector('.remove-item');
    const searchResults = item.querySelector('.product-search-results');
    
    // Product search (only for new items, existing items are readonly)
    if (!productSearch.readOnly) {
        let searchTimeout;
        productSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                fetch(`/products/search?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(products => {
                        searchResults.innerHTML = '';
                        if (products.length > 0) {
                            products.forEach(product => {
                                const div = document.createElement('div');
                                div.className = 'p-2 border-bottom product-option';
                                div.style.cursor = 'pointer';
                                div.innerHTML = `
                                    <div class="d-flex align-items-center">
                                        ${product.image_url ? `<img src="${product.image_url}" style="width: 30px; height: 30px; object-fit: cover; margin-right: 10px;">` : ''}
                                        <div>
                                            <div class="font-weight-bold">${product.name}</div>
                                            <small class="text-muted">${product.model_number} - ${product.category} - Stock: ${product.current_stock}</small>
                                            <div class="text-primary">₹${product.selling_price}</div>
                                        </div>
                                    </div>
                                `;
                                div.addEventListener('click', function() {
                                    productSearch.value = product.name + ' (' + product.model_number + ')';
                                    productIdInput.value = product.id;
                                    priceInput.value = product.selling_price;
                                    searchResults.style.display = 'none';
                                    calculateItemTotal(item);
                                });
                                searchResults.appendChild(div);
                            });
                            searchResults.style.display = 'block';
                        } else {
                            searchResults.innerHTML = '<div class="p-2 text-muted">No products found</div>';
                            searchResults.style.display = 'block';
                        }
                    })
                    .catch(error => {
                        console.error('Error searching products:', error);
                    });
            }, 300);
        });
        
        // Hide search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!item.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    }
    
    // Quantity change
    quantityInput.addEventListener('input', function() {
        calculateItemTotal(item);
    });
    
    // Price change
    priceInput.addEventListener('input', function() {
        calculateItemTotal(item);
    });
    
    // Remove item
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            item.remove();
            calculateOrderTotal();
        });
    }
}

function calculateItemTotal(item) {
    const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
    const price = parseFloat(item.querySelector('.price-input').value) || 0;
    const total = quantity * price;
    item.querySelector('.item-total').value = '₹' + total.toFixed(2);
    calculateOrderTotal();
}

function calculateOrderTotal() {
    let subtotal = 0;
    document.querySelectorAll('.item-total').forEach(function(input) {
        const value = input.value.replace('₹', '');
        subtotal += parseFloat(value) || 0;
    });
    
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = subtotal - discount;
    
    document.getElementById('subtotal').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('totalAmount').textContent = '₹' + total.toFixed(2);
}

// Discount input change
document.getElementById('discountInput').addEventListener('input', calculateOrderTotal);
</script>

<style>
.product-option:hover {
    background-color: #f8f9fa;
}

.product-search-results {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 0 0 4px 4px;
}

.product-option:last-child {
    border-bottom: none !important;
}
</style>
@endsection
