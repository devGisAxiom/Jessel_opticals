@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Fit Comparison Sessions</h6>
                        <p class="text-sm mb-0 text-muted">Manage your fit comparison sessions</p>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('comparison.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> New Fit Comparison
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                @if($sessions->count() > 0)
                    <div class="row p-4">
                        @foreach($sessions as $session)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 comparison-session-card">
                                <div class="card-header pb-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">{{ $session->session_name }}</h6>
                                        <span class="badge badge-sm bg-gradient-{{ $session->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-muted mb-0">{{ $session->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div class="card-body p-3">
                                    @if($session->images->count() > 0)
                                        <div class="comparison-preview">
                                            <div class="row">
                                                @foreach($session->images->take(4) as $image)
                                                <div class="col-6">
                                                    <div class="comparison-thumbnail">
                                                        <img src="{{ $image->image_url }}" 
                                                             alt="{{ $image->alt_text ?? 'Product image' }}"
                                                             class="img-fluid rounded"
                                                             style="width: 100%; height: 60px; object-fit: cover;">
                                                        @if($image->product_name)
                                                            <small class="d-block text-center text-xs text-muted mt-1">
                                                                {{ Str::limit($image->product_name, 15) }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-images text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted text-sm mt-2">No images uploaded</p>
                                        </div>
                                    @endif
                                    
                                    @if($session->notes)
                                        <div class="mt-3">
                                            <p class="text-sm text-muted mb-0">
                                                <strong>Notes:</strong> {{ Str::limit($session->notes, 100) }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer pt-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-xs text-muted">
                                            {{ $session->images->count() }} images
                                        </span>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('comparison.show', $session) }}" 
                                               class="btn btn-outline-primary btn-sm" 
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('comparison.edit', $session) }}" 
                                               class="btn btn-outline-secondary btn-sm" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('comparison.destroy', $session) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this comparison session?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-sm" 
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center py-3">
                        {{ $sessions->links('vendor.pagination.default') }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-images text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">No fit comparison sessions yet</h5>
                        <p class="text-muted">Create your first fit comparison session to start comparing products</p>
                        <a href="{{ route('comparison.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create First Fit Comparison
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.comparison-session-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.comparison-session-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.comparison-thumbnail {
    position: relative;
}

.comparison-preview {
    background: #f8f9fa;
    border-radius: 0.5rem;
    padding: 0.5rem;
}

.btn-group .btn {
    border-radius: 0.25rem !important;
    margin-left: 0.25rem;
}

.btn-group .btn:first-child {
    margin-left: 0;
}
</style>
@endsection
