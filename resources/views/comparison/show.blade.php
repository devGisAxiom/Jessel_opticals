@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>{{ $comparison->session_name }}</h6>
                        <p class="text-sm mb-0 text-muted">Comparison Session</p>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('comparison.edit', $comparison) }}" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('comparison.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($comparison->notes)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Notes:</strong> {{ $comparison->notes }}
                    </div>
                @endif

                @if($images->count() > 0)
                    <!-- Comparison Table -->
                    <div class="comparison-table-container">
                        <div class="table-responsive">
                            <table class="table comparison-table">
                                <thead>
                                    <tr>
                                        <th class="text-center comparison-header" colspan="2">
                                            <h6 class="mb-0">Fit Comparison</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i = 0; $i < $images->count(); $i += 2)
                                    <tr>
                                        <td class="text-center comparison-cell">
                                            @if(isset($images[$i]))
                                            <div class="product-info">
                                                @if($images[$i]->product_name)
                                                    <h6 class="mb-1">{{ $images[$i]->product_name }}</h6>
                                                @else
                                                    <h6 class="mb-1 text-muted">Product {{ $i + 1 }}</h6>
                                                @endif
                                            </div>
                                            <div class="comparison-image-container">
                                                <img src="{{ $images[$i]->image_url }}" 
                                                     alt="{{ $images[$i]->product_name ?? 'Product ' . ($i + 1) }}"
                                                     class="comparison-image"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#imageModal"
                                                     data-image-src="{{ $images[$i]->image_url }}"
                                                     data-image-title="{{ $images[$i]->product_name ?? 'Product ' . ($i + 1) }}">
                                            </div>
                                            @endif
                                        </td>
                                        <td class="text-center comparison-cell">
                                            @if(isset($images[$i + 1]))
                                            <div class="product-info">
                                                @if($images[$i + 1]->product_name)
                                                    <h6 class="mb-1">{{ $images[$i + 1]->product_name }}</h6>
                                                @else
                                                    <h6 class="mb-1 text-muted">Product {{ $i + 2 }}</h6>
                                                @endif
                                            </div>
                                            <div class="comparison-image-container">
                                                <img src="{{ $images[$i + 1]->image_url }}" 
                                                     alt="{{ $images[$i + 1]->product_name ?? 'Product ' . ($i + 2) }}"
                                                     class="comparison-image"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#imageModal"
                                                     data-image-src="{{ $images[$i + 1]->image_url }}"
                                                     data-image-title="{{ $images[$i + 1]->product_name ?? 'Product ' . ($i + 2) }}">
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Session Details -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Session Details</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><strong>Created:</strong> {{ $comparison->created_at->format('M d, Y H:i') }}</li>
                                        <li><strong>Status:</strong> 
                                            <span class="badge badge-sm bg-gradient-{{ $comparison->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($comparison->status) }}
                                            </span>
                                        </li>
                                        <li><strong>Images:</strong> {{ $images->count() }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Actions</h6>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('comparison.edit', $comparison) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i> Edit Fit Comparison
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-images text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">No images in this comparison</h5>
                        <p class="text-muted">This comparison session doesn't have any images yet.</p>
                        <a href="{{ route('comparison.edit', $comparison) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Images
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product image" class="img-fluid">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a id="downloadImage" href="" download class="btn btn-primary">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.comparison-table-container {
    background: #f8f9fa;
    border-radius: 1rem;
    padding: 2rem;
    margin-bottom: 2rem;
}

.comparison-table {
    margin-bottom: 0;
}

.comparison-table th {
    border: none;
    background: transparent;
    padding: 1rem;
    vertical-align: top;
}

.comparison-table td {
    border: none;
    padding: 1rem;
    vertical-align: middle;
    width: 50%;
}

.comparison-header {
    min-width: 200px;
}

.comparison-cell {
    min-width: 200px;
    width: 50%;
}

.product-info {
    margin-bottom: 1rem;
}

.product-info h6 {
    font-weight: 600;
    color: #344767;
}

.comparison-image-container {
    position: relative;
    border-radius: 0.5rem;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    cursor: pointer;
}

.comparison-image-container:hover {
    transform: scale(1.05);
}

.comparison-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
}

@media (max-width: 768px) {
    .comparison-table-container {
        padding: 1rem;
    }
    
    .comparison-image {
        height: 150px;
    }
    
    .comparison-header,
    .comparison-cell {
        min-width: 120px;
    }
}

@media print {
    .btn, .modal, .card-header {
        display: none !important;
    }
    
    .comparison-table-container {
        background: white !important;
        padding: 0 !important;
    }
    
    .comparison-image {
        height: 200px !important;
    }
}
</style>

<script>
// Image modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const imageModal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('imageModalLabel');
    const downloadLink = document.getElementById('downloadImage');

    imageModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const imageSrc = button.getAttribute('data-image-src');
        const imageTitle = button.getAttribute('data-image-title');
        
        modalImage.src = imageSrc;
        modalTitle.textContent = imageTitle;
        downloadLink.href = imageSrc;
    });


});
</script>
@endsection
