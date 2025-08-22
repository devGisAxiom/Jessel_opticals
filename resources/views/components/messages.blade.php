@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss" role="alert" data-auto-dismiss="5000">
        <span class="alert-text text-white">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss" role="alert" data-auto-dismiss="7000">
        <span class="alert-text text-white">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show alert-auto-dismiss" role="alert" data-auto-dismiss="6000">
        <span class="alert-text text-white">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('warning') }}
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show alert-auto-dismiss" role="alert" data-auto-dismiss="5000">
        <span class="alert-text text-white">
            <i class="fas fa-info-circle me-2"></i>
            {{ session('info') }}
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss" role="alert" data-auto-dismiss="8000">
        <span class="alert-text text-white">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
@endif
