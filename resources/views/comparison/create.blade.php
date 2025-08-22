@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Create New Fit Comparison Session</h6>
                        <p class="text-sm mb-0 text-muted">Upload up to 4 product images for fit comparison</p>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('comparison.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('comparison.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session_name" class="form-control-label">Session Name *</label>
                                <input type="text" 
                                       class="form-control @error('session_name') is-invalid @enderror" 
                                       id="session_name" 
                                       name="session_name" 
                                       value="{{ old('session_name') }}" 
                                       placeholder="e.g., Frame Comparison - Round vs Square"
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
                                          rows="3" 
                                          placeholder="Add any notes about this comparison session...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">Fit Images (Upload up to 4 images)</h6>
                    
                    <div class="row" id="imageUploadContainer">
                        @for($i = 0; $i < 4; $i++)
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="image-upload-card">
                                <div class="image-preview" id="preview_{{ $i }}">
                                    <div class="upload-placeholder">
                                        <i class="fas fa-camera text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted text-sm mt-2">Click to upload or take photo</p>
                                    </div>
                                </div>
                                <input type="file" 
                                       class="image-input" 
                                       name="images[]" 
                                       id="image_{{ $i }}" 
                                       accept="image/*" 
                                       data-preview="preview_{{ $i }}"
                                       style="display: none;">
                                
                                <!-- Camera capture input -->
                                <input type="file" 
                                       class="camera-input" 
                                       name="images[]" 
                                       id="camera_{{ $i }}" 
                                       accept="image/*" 
                                       capture="environment"
                                       data-preview="preview_{{ $i }}"
                                       style="display: none;">
                                
                                <div class="mt-3">
                                    <div class="btn-group w-100 mb-2" role="group">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="openFileInput({{ $i }})">
                                            <i class="fas fa-upload"></i> Upload
                                        </button>
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="openCamera({{ $i }})">
                                            <i class="fas fa-camera"></i> Camera
                                        </button>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">Product Name</label>
                                        <input type="text" 
                                               class="form-control" 
                                               name="product_names[]" 
                                               placeholder="Product name">
                                    </div>
                                    <div class="form-group mt-2">
                                        <label class="form-control-label">Description</label>
                                        <input type="text" 
                                               class="form-control" 
                                               name="alt_texts[]" 
                                               placeholder="Brief description">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('comparison.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Fit Comparison Session
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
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

.image-preview {
    width: 100%;
    height: 150px;
    border-radius: 0.5rem;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 1px solid #dee2e6;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-placeholder {
    color: #6c757d;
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
    const imageInputs = document.querySelectorAll('.image-input');
    const cameraInputs = document.querySelectorAll('.camera-input');
    const imageCards = document.querySelectorAll('.image-upload-card');

    // Handle file uploads
    imageInputs.forEach((input, index) => {
        const card = imageCards[index];
        const preview = document.getElementById(input.dataset.preview);

        // Handle file selection
        input.addEventListener('change', function(e) {
            handleFileSelection(e.target.files[0], preview, card);
        });
    });

    // Handle camera captures
    cameraInputs.forEach((input, index) => {
        const card = imageCards[index];
        const preview = document.getElementById(input.dataset.preview);

        // Handle camera capture
        input.addEventListener('change', function(e) {
            handleFileSelection(e.target.files[0], preview, card);
        });
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const sessionName = document.getElementById('session_name').value.trim();
        const imageInputs = document.querySelectorAll('.image-input');
        const cameraInputs = document.querySelectorAll('.camera-input');
        let hasImages = false;

        // Check both file inputs and camera inputs
        imageInputs.forEach(input => {
            if (input.files.length > 0) {
                hasImages = true;
            }
        });

        cameraInputs.forEach(input => {
            if (input.files.length > 0) {
                hasImages = true;
            }
        });

        if (!sessionName) {
            e.preventDefault();
            alert('Please enter a session name.');
            return;
        }

        if (!hasImages) {
            e.preventDefault();
            alert('Please upload at least one image or take a photo.');
            return;
        }
    });
});

// Global functions for button clicks
function openFileInput(index) {
    document.getElementById(`image_${index}`).click();
}

function openCamera(index) {
    document.getElementById(`camera_${index}`).click();
}

function handleFileSelection(file, preview, card) {
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            card.classList.add('has-image');
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
