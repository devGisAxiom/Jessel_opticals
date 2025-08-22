@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Vendors</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('vendors.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Vendor
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <!-- Search and Filter Form -->
                <div class="p-4">
                    <form method="GET" action="{{ route('vendors.index') }}" class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search vendors..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                            <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                        </div>
                    </form>
                </div>

                <!-- Vendors Table -->
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vendor</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Contact</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Purchases</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendors as $vendor)
                            <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                                                            <div class="avatar avatar-sm bg-gradient-secondary me-3 d-flex align-items-center justify-content-center">
                                        <span class="text-white font-weight-bold">{{ strtoupper(substr($vendor->name, 0, 1)) }}</span>
                                    </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $vendor->name }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ Str::limit($vendor->address, 50) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $vendor->email }}</p>
                                    <p class="text-xs text-secondary mb-0">{{ $vendor->phone }}</p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <span class="badge badge-sm bg-gradient-info">{{ $vendor->purchases_count }}</span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    @if($vendor->status === 'active')
                                        <span class="badge badge-sm bg-gradient-success">Active</span>
                                    @else
                                        <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="View vendor">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-link text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit vendor">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger font-weight-bold text-xs" onclick="return confirm('Are you sure you want to delete this vendor?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <p class="text-muted">No vendors found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing {{ $vendors->firstItem() ?? 0 }} to {{ $vendors->lastItem() ?? 0 }} of {{ $vendors->total() }} results
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center py-3">
                    {{ $vendors->links('vendor.pagination.default') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
