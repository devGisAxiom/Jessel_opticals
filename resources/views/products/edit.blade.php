@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6">
                            <h6>Edit Product</h6>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Product
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="parent_category_id" class="form-control-label">Category</label>
                                    <select class="form-control" id="parent_category_id" name="parent_category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($parentCategories as $category)
                                            <option value="{{ $category->id }}" 
                                                {{ old('parent_category_id', $product->category->parent_id ?? $product->category->id) == $category->id ? 'selected' : '' }}>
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
                                        @foreach($subcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}" 
                                                {{ old('category_id', $product->category_id) == $subcategory->id ? 'selected' : '' }}>
                                                {{ $subcategory->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="model_number" class="form-control-label">Model Number</label>
                                    <input class="form-control" type="text" id="model_number" name="model_number" value="{{ old('model_number', $product->model_number) }}" required>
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
                                    <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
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
                                    <input class="form-control" type="number" step="0.01" id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required>
                                    @error('selling_price')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-control-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
                                    <input class="form-control" type="number" id="current_stock" name="current_stock" value="{{ old('current_stock', $product->current_stock) }}" required>
                                    @error('current_stock')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="low_stock_threshold" class="form-control-label">Low Stock Threshold</label>
                                    <input class="form-control" type="number" id="low_stock_threshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required>
                                    @error('low_stock_threshold')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="image_upload" class="form-control-label">Upload Images</label>
                                    <div class="dropzone-container">
                                        <div id="imageDropzone" class="dropzone-area">
                                            <div class="dropzone-content">
                                                <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 2rem;"></i>
                                                <p class="mt-2 mb-1">Drag & drop images here or click to browse</p>
                                                <small class="text-muted">Supports: JPG, PNG, GIF (Max: 2MB each)</small>
                                            </div>
                                            <input type="file" id="image_upload" name="image" accept="image/*" style="display: none;">
                                        </div>
                                        <div id="uploadProgress" class="progress mt-2" style="display: none;">
                                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="specifications" class="form-control-label">Specifications</label>
                                    <textarea class="form-control" id="specifications" name="specifications" rows="4">{{ old('specifications', $product->specifications) }}</textarea>
                                    @error('specifications')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Existing Images -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header pb-0">
                                        <h6 class="mb-0">Product Images (<span id="imageCount">{{ $product->images->count() }}</span> images)</h6>
                                        <small class="text-muted">Drag to reorder, click star to set primary, or delete images.</small>
                                    </div>
                                    <div class="card-body">
                                        <div id="imagesContainer" class="row">
                                            @if($product->images->count() > 0)
                                                @foreach($product->images->sortBy('sort_order') as $image)
                                                    <div class="col-md-3 mb-3 image-item" data-image-id="{{ $image->id }}" data-sort-order="{{ $image->sort_order }}">
                                                        <div class="card position-relative">
                                                            <div class="position-absolute top-0 end-0 p-2">
                                                                <button type="button" class="btn btn-sm btn-outline-warning set-primary-btn" 
                                                                        onclick="setPrimaryImage({{ $image->id }}, '{{ $product->id }}')"
                                                                        data-image-id="{{ $image->id }}"
                                                                        title="Set as Primary">
                                                                    <i class="fas fa-star {{ $image->is_primary ? 'text-warning' : 'text-muted' }}"></i>
                                                                </button>
                                                            </div>
                                                            <div class="position-absolute top-0 start-0 p-2">
                                                                <div class="drag-handle" style="cursor: move;">
                                                                    <i class="fas fa-grip-vertical text-white"></i>
                                                                </div>
                                                            </div>
                                                            <img src="{{ $image->image_url }}" 
                                                                 class="card-img-top" 
                                                                 alt="Product Image" 
                                                                 style="height: 150px; object-fit: cover;"
                                                                 onerror="this.onerror=null; this.src='{{ asset('assets/img/placeholder-image.png') }}'; this.style.backgroundColor='#f8f9fa'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.innerHTML='<i class=\'fas fa-image text-muted\' style=\'font-size: 2rem;\'></i>';">
                                                            <div class="card-body p-2">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    @if($image->is_primary)
                                                                        <span class="badge badge-sm bg-gradient-success">Primary</span>
                                                                    @else
                                                                        <span class="badge badge-sm bg-gradient-secondary">Secondary</span>
                                                                    @endif
                                                                    <small class="text-muted">Order: <span class="sort-order">{{ $image->sort_order }}</span></small>
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                            onclick="deleteImage({{ $image->id }}, '{{ $product->id }}')"
                                                                            {{ $product->images->count() == 1 ? 'disabled' : '' }}>
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </button>
                                                                    <small class="text-muted">{{ $image->id }}</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="col-12">
                                                    <div class="text-center py-4">
                                                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                                        <p class="text-muted mt-2">No images uploaded yet</p>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Update Product</button>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dropzone-area {
    border: 2px dashed #dee2e6;
    border-radius: 0.5rem;
    padding: 2rem;
    text-align: center;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
    cursor: pointer;
}

.dropzone-area:hover {
    border-color: #2152ff;
    background-color: #f0f4ff;
}

.dropzone-area.dragover {
    border-color: #2152ff;
    background-color: #e8f2ff;
}

.dropzone-content {
    pointer-events: none;
}

.image-item {
    transition: transform 0.2s ease;
}

.image-item:hover {
    transform: translateY(-2px);
}

.drag-handle {
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 0.25rem;
    padding: 0.25rem;
}

.set-primary-btn {
    background-color: rgba(0, 0, 0, 0.5);
    border: none;
    border-radius: 0.25rem;
    padding: 0.25rem;
}

.set-primary-btn:hover {
    background-color: rgba(0, 0, 0, 0.7);
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category management
    const parentCategorySelect = document.getElementById('parent_category_id');
    const subcategorySelect = document.getElementById('category_id');
    const currentSubcategoryId = '{{ $product->category_id }}';
    const currentParentId = '{{ $product->category->parent_id ?? $product->category->id }}';
    
    parentCategorySelect.addEventListener('change', function() {
        const parentId = this.value;
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        
        if (parentId) {
            fetch(`/categories/${parentId}/subcategories`)
                .then(response => response.json())
                .then(subcategories => {
                    subcategories.forEach(subcategory => {
                        const option = document.createElement('option');
                        option.value = subcategory.id;
                        option.textContent = subcategory.name;
                        if (subcategory.id == currentSubcategoryId) {
                            option.selected = true;
                        }
                        subcategorySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading subcategories:', error);
                });
        }
    });
    
    if (parentCategorySelect.value) {
        parentCategorySelect.dispatchEvent(new Event('change'));
    }
    
    if (currentParentId && currentParentId != currentSubcategoryId) {
        parentCategorySelect.value = currentParentId;
        setTimeout(() => {
            parentCategorySelect.dispatchEvent(new Event('change'));
        }, 100);
    }

    // Image upload functionality
    const dropzone = document.getElementById('imageDropzone');
    const fileInput = document.getElementById('image_upload');
    const progressBar = document.getElementById('uploadProgress');
    const progressBarInner = progressBar.querySelector('.progress-bar');
    const imagesContainer = document.getElementById('imagesContainer');
    const imageCount = document.getElementById('imageCount');

    // Drag and drop functionality
    dropzone.addEventListener('click', () => fileInput.click());
    
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });
    
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('dragover');
    });
    
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileUpload(files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileUpload(e.target.files[0]);
        }
    });

    function handleFileUpload(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Image size must be less than 2MB.');
            return;
        }

        const formData = new FormData();
        formData.append('image', file);

        progressBar.style.display = 'block';
        progressBarInner.style.width = '0%';

        fetch(`/products/{{ $product->id }}/images`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addImageToContainer(data.image);
                updateImageCount();
                showAlert('Image uploaded successfully!', 'success');
            } else {
                showAlert('Upload failed: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Upload failed. Please try again.', 'error');
        })
        .finally(() => {
            progressBar.style.display = 'none';
            fileInput.value = '';
        });
    }

    function addImageToContainer(imageData) {
        const imageHtml = `
            <div class="col-md-3 mb-3 image-item" data-image-id="${imageData.id}" data-sort-order="${imageData.sort_order}">
                <div class="card position-relative">
                    <div class="position-absolute top-0 end-0 p-2">
                        <button type="button" class="btn btn-sm btn-outline-warning set-primary-btn" 
                                onclick="setPrimaryImage(${imageData.id}, '{{ $product->id }}')"
                                data-image-id="${imageData.id}"
                                title="Set as Primary">
                            <i class="fas fa-star ${imageData.is_primary ? 'text-warning' : 'text-muted'}"></i>
                        </button>
                    </div>
                    <div class="position-absolute top-0 start-0 p-2">
                        <div class="drag-handle" style="cursor: move;">
                            <i class="fas fa-grip-vertical text-white"></i>
                        </div>
                    </div>
                    <img src="${imageData.image_url}" 
                         class="card-img-top" 
                         alt="Product Image" 
                         style="height: 150px; object-fit: cover;">
                    <div class="card-body p-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-sm ${imageData.is_primary ? 'bg-gradient-success' : 'bg-gradient-secondary'}">
                                ${imageData.is_primary ? 'Primary' : 'Secondary'}
                            </span>
                            <small class="text-muted">Order: <span class="sort-order">${imageData.sort_order}</span></small>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="deleteImage(${imageData.id}, '{{ $product->id }}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            <small class="text-muted">${imageData.id}</small>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove "no images" message if it exists
        const noImagesDiv = imagesContainer.querySelector('.col-12');
        if (noImagesDiv && noImagesDiv.querySelector('.text-muted')) {
            noImagesDiv.remove();
        }

        imagesContainer.insertAdjacentHTML('beforeend', imageHtml);
    }

    function updateImageCount() {
        const count = imagesContainer.querySelectorAll('.image-item').length;
        imageCount.textContent = count;
    }

    // Initialize Sortable for drag and drop reordering
    new Sortable(imagesContainer, {
        animation: 150,
        handle: '.drag-handle',
        onEnd: function(evt) {
            const imageItem = evt.item;
            const imageId = imageItem.dataset.imageId;
            const newPosition = evt.newIndex;
            
            fetch(`/products/{{ $product->id }}/images/${imageId}/reorder`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ new_position: newPosition })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update sort order numbers
                    const imageItems = imagesContainer.querySelectorAll('.image-item');
                    imageItems.forEach((item, index) => {
                        item.dataset.sortOrder = index;
                        const sortOrderSpan = item.querySelector('.sort-order');
                        if (sortOrderSpan) {
                            sortOrderSpan.textContent = index;
                        }
                    });
                    showAlert('Image order updated successfully!', 'success');
                } else {
                    showAlert('Failed to update image order: ' + data.message, 'error');
                    // Revert the order
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Failed to update image order. Please try again.', 'error');
                window.location.reload();
            });
        }
    });
});

function setPrimaryImage(imageId, productId) {
    fetch(`/products/${productId}/images/${imageId}/primary`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            const imageItems = document.querySelectorAll('.image-item');
            imageItems.forEach(item => {
                const starIcon = item.querySelector('.set-primary-btn i');
                const badge = item.querySelector('.badge');
                
                if (item.dataset.imageId == imageId) {
                    starIcon.className = 'fas fa-star text-warning';
                    badge.className = 'badge badge-sm bg-gradient-success';
                    badge.textContent = 'Primary';
                } else {
                    starIcon.className = 'fas fa-star text-muted';
                    badge.className = 'badge badge-sm bg-gradient-secondary';
                    badge.textContent = 'Secondary';
                }
            });
            showAlert('Primary image updated successfully!', 'success');
        } else {
            showAlert('Failed to update primary image: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Failed to update primary image. Please try again.', 'error');
    });
}

function deleteImage(imageId, productId) {
    if (confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
        fetch(`/products/${productId}/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const imageItem = document.querySelector(`[data-image-id="${imageId}"]`);
                if (imageItem) {
                    imageItem.remove();
                    updateImageCount();
                    
                    // Show "no images" message if no images left
                    const remainingImages = document.querySelectorAll('.image-item');
                    if (remainingImages.length === 0) {
                        const imagesContainer = document.getElementById('imagesContainer');
                        imagesContainer.innerHTML = `
                            <div class="col-12">
                                <div class="text-center py-4">
                                    <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-2">No images uploaded yet</p>
                                </div>
                            </div>
                        `;
                    }
                }
                showAlert('Image deleted successfully!', 'success');
            } else {
                showAlert('Error: ' + data.error, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while deleting the image.', 'error');
        });
    }
}

function updateImageCount() {
    const imageCount = document.getElementById('imageCount');
    const count = document.querySelectorAll('.image-item').length;
    imageCount.textContent = count;
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-auto-dismiss`;
    alertDiv.setAttribute('data-auto-dismiss', '3000');
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
    `;
    
    // Insert at the top of the page
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-dismiss after 3 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>
@endsection
