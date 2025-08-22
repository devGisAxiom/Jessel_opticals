@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Add New Product</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_category_id" class="form-control-label">Category</label>
                                <select class="form-control" id="parent_category_id" name="parent_category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($parentCategories as $category)
                                        <option value="{{ $category->id }}" {{ old('parent_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_category_id')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category_id" class="form-control-label">Subcategory</label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">Select Category First</option>
                                </select>
                                @error('category_id')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model_number" class="form-control-label">Model Number</label>
                                <input class="form-control" type="text" id="model_number" name="model_number" value="{{ old('model_number') }}" required>
                                @error('model_number')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Product Name</label>
                                <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="selling_price" class="form-control-label">Selling Price</label>
                                <input class="form-control" type="number" step="0.01" id="selling_price" name="selling_price" value="{{ old('selling_price') }}" required>
                                @error('selling_price')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-control-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="current_stock" class="form-control-label">Current Stock</label>
                                <input class="form-control" type="number" id="current_stock" name="current_stock" value="{{ old('current_stock', 0) }}" required>
                                @error('current_stock')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="low_stock_threshold" class="form-control-label">Low Stock Threshold</label>
                                <input class="form-control" type="number" id="low_stock_threshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}" required>
                                @error('low_stock_threshold')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="images" class="form-control-label">Product Images</label>
                                <input class="form-control" type="file" id="images" name="images[]" multiple accept="image/*">
                                <small class="form-text text-muted">You can select multiple images. First image will be the primary image.</small>
                                @error('images.*')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="specifications" class="form-control-label">Specifications</label>
                                <textarea class="form-control" id="specifications" name="specifications" rows="4">{{ old('specifications') }}</textarea>
                                @error('specifications')
                                    <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Create Product</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const parentCategorySelect = document.getElementById('parent_category_id');
    const subcategorySelect = document.getElementById('category_id');
    
    parentCategorySelect.addEventListener('change', function() {
        const parentId = this.value;
        
        // Clear subcategory options
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        
        if (parentId) {
            // Fetch subcategories via AJAX
            fetch(`/categories/${parentId}/subcategories`)
                .then(response => response.json())
                .then(subcategories => {
                    subcategories.forEach(subcategory => {
                        const option = document.createElement('option');
                        option.value = subcategory.id;
                        option.textContent = subcategory.name;
                        subcategorySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading subcategories:', error);
                });
        }
    });
});
</script>
@endsection
