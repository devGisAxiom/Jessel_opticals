@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Edit Fit Comparison Session</h6>
                        <p class="text-sm mb-0 text-muted">Modify your fit comparison session</p>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('comparison.show', $comparison) }}" class="btn btn-secondary btn-sm me-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('comparison.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('comparison.update', $comparison) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session_name" class="form-control-label">Session Name *</label>
                                <input type="text" 
                                       class="form-control @error('session_name') is-invalid @enderror" 
                                       id="session_name" 
                                       name="session_name" 
                                       value="{{ old('session_name', $comparison->session_name) }}" 
                                       required>
                                @error('session_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes" class="form-control-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="3">{{ old('notes', $comparison->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Existing Images -->
                    @if($images->count() > 0)
                        <h6 class="mb-3">Existing Images</h6>
                        <div class="row mb-4">
                            @foreach($images as $image)
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="existing-image-card">
                                    <div class="image-preview">
                                        <img src="{{ $image->image_url }}" 
                                             alt="{{ $image->alt_text ?? 'Product image' }}"
                                             class="img-fluid rounded">
                                        <div class="image-overlay">
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm"
                                                    onclick="deleteImage({{ $image->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="image_ids[]" value="{{ $image->id }}">
                                    <div class="mt-3">
                                        <div class="form-group">
                                            <label class="form-control-label">Product Name</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="product_names[]" 
                                                   value="{{ $image->product_name }}"
                                                   placeholder="Product name">
                                        </div>
                                        <div class="form-group mt-2">
                                            <label class="form-control-label">Description</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="alt_texts[]" 
                                                   value="{{ $image->alt_text }}"
                                                   placeholder="Brief description">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Add New Images -->
                    @if($images->count() < 4)
                        <h6 class="mb-3">Add New Images ({{ 4 - $images->count() }} remaining)</h6>
                        <div class="row" id="newImageUploadContainer">
                            @for($i = 0; $i < (4 - $images->count()); $i++)
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="image-upload-card">
                                    <div class="image-preview" id="new_preview_{{ $i }}">
                                        <div class="upload-placeholder">
                                            <i class="fas fa-camera text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted text-sm mt-2">Click to upload or take photo</p>
                                        </div>
                                    </div>
                                    <input type="file" 
                                           class="new-image-input" 
                                           name="new_images[]" 
                                           id="new_image_{{ $i }}" 
                                           accept="image/*" 
                                           data-preview="new_preview_{{ $i }}"
                                           style="display: none;">
                                    
                                    <!-- Camera capture input for new images -->
                                    <input type="file" 
                                           class="new-camera-input" 
                                           name="new_images[]" 
                                           id="new_camera_{{ $i }}" 
                                           accept="image/*" 
                                           capture="environment"
                                           data-preview="new_preview_{{ $i }}"
                                           style="display: none;">
                                    
                                    <div class="mt-3">
                                        <div class="btn-group w-100 mb-2" role="group">
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="openNewFileInput({{ $i }})">
                                                <i class="fas fa-upload"></i> Upload
                                            </button>
                                            <button type="button" class="btn btn-outline-success btn-sm" onclick="openNewCamera({{ $i }})">
                                                <i class="fas fa-camera"></i> Camera
                                            </button>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-control-label">Product Name</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="new_product_names[]" 
                                                   placeholder="Product name">
                                        </div>
                                        <div class="form-group mt-2">
                                            <label class="form-control-label">Description</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="new_alt_texts[]" 
                                                   placeholder="Brief description">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('comparison.show', $comparison) }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Fit Comparison Session
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Image Form -->
<form id="deleteImageForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
.existing-image-card {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    padding: 1rem;
    background: white;
    position: relative;
}

.image-preview {
    position: relative;
    width: 100%;
    height: 150px;
    border-radius: 0.5rem;
    overflow: hidden;
    background: #f8f9fa;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-overlay {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-preview:hover .image-overlay {
    opacity: 1;
}

.image-upload-card {
    border: 2px dashed #dee2e6;
    border-radius: 0.5rem;
    padding: 1rem;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    background: #f8f9fa;
}

.image-upload-card:hover {
    border-color: #2152ff;
    background: #e3f2fd;
}

.upload-placeholder {
    color: #6c757d;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
}

.image-upload-card.has-image {
    border-color: #28a745;
    background: #d4edda;
}

.image-upload-card.has-image:hover {
    border-color: #1e7e34;
    background: #c3e6cb;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newImageInputs = document.querySelectorAll('.new-image-input');
    const newCameraInputs = document.querySelectorAll('.new-camera-input');
    const newImageCards = document.querySelectorAll('.image-upload-card');

    // Handle new file uploads
    newImageInputs.forEach((input, index) => {
        const card = newImageCards[index];
        const preview = document.getElementById(input.dataset.preview);

        // Handle file selection
        input.addEventListener('change', function(e) {
            handleFileSelection(e.target.files[0], preview, card);
        });
    });

    // Handle new camera captures
    newCameraInputs.forEach((input, index) => {
        const card = newImageCards[index];
        const preview = document.getElementById(input.dataset.preview);

        // Handle camera capture
        input.addEventListener('change', function(e) {
            handleFileSelection(e.target.files[0], preview, card);
        });
    });
});

// Global functions for new image button clicks
function openNewFileInput(index) {
    document.getElementById(`new_image_${index}`).click();
}

function openNewCamera(index) {
    document.getElementById(`new_camera_${index}`).click();
}

function handleFileSelection(file, preview, card) {
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">`;
            card.classList.add('has-image');
        };
        reader.readAsDataURL(file);
    }
}

function deleteImage(imageId) {
    if (confirm('Are you sure you want to delete this image?')) {
        const form = document.getElementById('deleteImageForm');
        form.action = `/comparison/{{ $comparison->id }}/images/${imageId}`;
        form.submit();
    }
}
</script>
@endsection
