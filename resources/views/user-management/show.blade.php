@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6">
                            <h6>Employee Details</h6>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('user-management.edit', $user) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit Employee
                            </a>
                            <a href="{{ route('user-management.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Full Name</label>
                                        <p class="form-control-static">{{ $user->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Username</label>
                                        <p class="form-control-static">{{ $user->username }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Email</label>
                                        <p class="form-control-static">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Role</label>
                                        <p class="form-control-static">
                                            <span class="badge badge-sm bg-gradient-{{ $user->role->name === 'admin' ? 'primary' : 'success' }}">
                                                {{ ucfirst($user->role->name) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Joined Date</label>
                                        <p class="form-control-static">{{ $user->created_at->format('M d, Y \a\t h:i A') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Last Updated</label>
                                        <p class="form-control-static">{{ $user->updated_at->format('M d, Y \a\t h:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="avatar avatar-xl bg-gradient-secondary mx-auto d-flex align-items-center justify-content-center mb-3">
                                    <span class="text-white font-weight-bold" style="font-size: 2rem;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <h5 class="mb-0">{{ $user->name }}</h5>
                                <p class="text-sm text-secondary mb-0">{{ ucfirst($user->role->name) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
