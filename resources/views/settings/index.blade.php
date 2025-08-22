@extends('layouts.user_type.auth')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>System Settings</h6>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Notification Settings -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Low Stock Notifications</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="low_stock_notification_email" class="form-control-label">Notification Email</label>
                                            <input type="email" 
                                                   class="form-control {{ isset($errors) && $errors->has('low_stock_notification_email') ? 'is-invalid' : '' }}" 
                                                   id="low_stock_notification_email" 
                                                   name="low_stock_notification_email" 
                                                   value="{{ $notificationSettings->where('key', 'low_stock_notification_email')->first()->value ?? 'admin@jessalopticals.com' }}"
                                                   required>
                                            @if(isset($errors) && $errors->has('low_stock_notification_email'))
                                                <div class="invalid-feedback">{{ $errors->first('low_stock_notification_email') }}</div>
                                            @endif
                                            <small class="form-text text-muted">Email address to receive low stock notifications</small>
                                        </div>

                                        <div class="form-group">
                                            <label for="low_stock_threshold" class="form-control-label">Low Stock Threshold</label>
                                            <input type="number" 
                                                   class="form-control {{ isset($errors) && $errors->has('low_stock_threshold') ? 'is-invalid' : '' }}" 
                                                   id="low_stock_threshold" 
                                                   name="low_stock_threshold" 
                                                   value="{{ $notificationSettings->where('key', 'low_stock_threshold')->first()->value ?? 10 }}"
                                                   min="1" 
                                                   required>
                                            @if(isset($errors) && $errors->has('low_stock_threshold'))
                                                <div class="invalid-feedback">{{ $errors->first('low_stock_threshold') }}</div>
                                            @endif
                                            <small class="form-text text-muted">Products with stock below this number will trigger notifications</small>
                                        </div>

                                        <div class="form-group">
                                            <label for="low_stock_notification_frequency" class="form-control-label">Notification Frequency</label>
                                            <select class="form-control {{ isset($errors) && $errors->has('low_stock_notification_frequency') ? 'is-invalid' : '' }}" 
                                                    id="low_stock_notification_frequency" 
                                                    name="low_stock_notification_frequency" 
                                                    required>
                                                <option value="daily" {{ ($notificationSettings->where('key', 'low_stock_notification_frequency')->first()->value ?? 'daily') == 'daily' ? 'selected' : '' }}>Daily</option>
                                                <option value="weekly" {{ ($notificationSettings->where('key', 'low_stock_notification_frequency')->first()->value ?? 'daily') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                            </select>
                                            @if(isset($errors) && $errors->has('low_stock_notification_frequency'))
                                                <div class="invalid-feedback">{{ $errors->first('low_stock_notification_frequency') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-check form-switch settings-toggle">
                                            <input class="form-check-input settings-toggle-input" 
                                                   type="checkbox" 
                                                   id="low_stock_notifications_enabled" 
                                                   name="low_stock_notifications_enabled" 
                                                   {{ ($notificationSettings->where('key', 'low_stock_notifications_enabled')->first()->value ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label settings-toggle-label" for="low_stock_notifications_enabled">
                                                Enable Low Stock Notifications
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Company Settings -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Company Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="company_name" class="form-control-label">Company Name</label>
                                            <input type="text" 
                                                   class="form-control {{ isset($errors) && $errors->has('company_name') ? 'is-invalid' : '' }}" 
                                                   id="company_name" 
                                                   name="company_name" 
                                                   value="{{ $generalSettings->where('key', 'company_name')->first()->value ?? 'Jessal Opticals' }}"
                                                   required>
                                            @if(isset($errors) && $errors->has('company_name'))
                                                <div class="invalid-feedback">{{ $errors->first('company_name') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="company_email" class="form-control-label">Company Email</label>
                                            <input type="email" 
                                                   class="form-control {{ isset($errors) && $errors->has('company_email') ? 'is-invalid' : '' }}" 
                                                   id="company_email" 
                                                   name="company_email" 
                                                   value="{{ $generalSettings->where('key', 'company_email')->first()->value ?? 'info@jessalopticals.com' }}"
                                                   required>
                                            @if(isset($errors) && $errors->has('company_email'))
                                                <div class="invalid-feedback">{{ $errors->first('company_email') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="company_phone" class="form-control-label">Company Phone</label>
                                            <input type="text" 
                                                   class="form-control {{ isset($errors) && $errors->has('company_phone') ? 'is-invalid' : '' }}" 
                                                   id="company_phone" 
                                                   name="company_phone" 
                                                   value="{{ $generalSettings->where('key', 'company_phone')->first()->value ?? '+91 1234567890' }}"
                                                   required>
                                            @if(isset($errors) && $errors->has('company_phone'))
                                                <div class="invalid-feedback">{{ $errors->first('company_phone') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="company_address" class="form-control-label">Company Address</label>
                                            <textarea class="form-control {{ isset($errors) && $errors->has('company_address') ? 'is-invalid' : '' }}" 
                                                      id="company_address" 
                                                      name="company_address" 
                                                      rows="3" 
                                                      required>{{ $generalSettings->where('key', 'company_address')->first()->value ?? '123 Main Street, City, State, PIN' }}</textarea>
                                            @if(isset($errors) && $errors->has('company_address'))
                                                <div class="invalid-feedback">{{ $errors->first('company_address') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

