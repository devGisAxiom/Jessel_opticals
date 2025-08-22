@extends('layouts.user_type.auth')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-6">
                        <h6>Category Details</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary btn-sm">
                            <i class="ni ni-ruler-pencil"></i> Edit Category
                        </a>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ni ni-bold-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Category Information -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-3">Category Information</h6>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Name:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $category->name }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Full Path:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $category->full_name }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Parent Category:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($category->parent)
                                            <a href="{{ route('categories.show', $category->parent) }}" class="text-primary">
                                                {{ $category->parent->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">Main Category</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Status:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($category->status === 'active')
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Products Count:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge badge-sm bg-gradient-info">{{ $category->products->count() }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Subcategories:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge badge-sm bg-gradient-secondary">{{ $category->children->count() }}</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Created:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $category->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>Last Updated:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $category->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subcategories -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Subcategories</h6>
                            </div>
                            <div class="card-body">
                                @if($category->children->count() > 0)
                                    <div class="list-group">
                                        @foreach($category->children as $child)
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1">{{ $child->name }}</h6>
                                                    <small class="text-muted">{{ $child->products->count() }} products</small>
                                                </div>
                                                <div>
                                                    @if($child->status === 'active')
                                                        <span class="badge badge-sm bg-gradient-success">Active</span>
                                                    @else
                                                        <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                                    @endif
                                                    <a href="{{ route('categories.show', $child) }}" class="btn btn-link btn-sm">
                                                        <i class="ni ni-single-02"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted text-center">No subcategories found</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products in this Category -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Products in this Category</h6>
                            </div>
                            <div class="card-body">
                                @if($category->products->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Model Number</th>
                                                    <th>Price</th>
                                                    <th>Stock</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($category->products->take(10) as $product)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if($product->primaryImage)
                                                                    <img src="{{ $product->primaryImage->image_url }}" class="avatar avatar-sm me-2" alt="{{ $product->name }}">
                                                                @else
                                                                    <div class="avatar avatar-sm bg-gradient-secondary me-2">
                                                                        <i class="ni ni-box-2"></i>
                                                                    </div>
                                                                @endif
                                                                <span>{{ $product->name }}</span>
                                                            </div>
                                                        </td>
                                                        <td>{{ $product->model_number }}</td>
                                                        <td>₹{{ number_format($product->selling_price, 2) }}</td>
                                                        <td>
                                                            @if($product->isLowStock())
                                                                <span class="badge badge-sm bg-gradient-danger">{{ $product->current_stock }}</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-success">{{ $product->current_stock }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($product->status === 'active')
                                                                <span class="badge badge-sm bg-gradient-success">Active</span>
                                                            @else
                                                                <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('products.show', $product) }}" class="btn btn-link btn-sm">
                                                                <i class="ni ni-single-02"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @if($category->products->count() > 10)
                                        <div class="text-center mt-3">
                                            <p class="text-muted">Showing first 10 products. <a href="{{ route('products.index', ['category_id' => $category->id]) }}">View all products</a></p>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-muted text-center">No products found in this category</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
