@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Product Details</h1>
        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @php
                        $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                    @endphp
                    @if($primaryImage)
                        <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
                        @if($product->images->count() > 1)
                            <div class="mt-2">
                                <small class="text-muted">{{ $product->images->count() }} images total</small>
                            </div>
                        @endif
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" style="height: 300px;">
                            <span class="text-muted">No image available</span>
                        </div>
                    @endif
                    
                    <h5>{{ $product->name }}</h5>
                    
                    <div class="d-flex justify-content-center mt-3">
                        @if($product->is_active)
                            <span class="badge bg-success me-2">Active</span>
                        @else
                            <span class="badge bg-danger me-2">Inactive</span>
                        @endif
                        
                        @if($product->featured)
                            <span class="badge bg-primary">Featured</span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pricing</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Regular Price:</span>
                        <strong>${{ number_format($product->price, 2) }}</strong>
                    </div>
                    
                    @if($product->sale_price)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sale Price:</span>
                        <strong class="text-danger">${{ number_format($product->sale_price, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Discount:</span>
                        <strong class="text-success">
                            {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                        </strong>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th style="width: 150px;">ID</th>
                            <td>{{ $product->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td>{{ $product->slug }}</td>
                        </tr>
                        <tr>
                            <th>Category</th>
                            <td>
                                @foreach($product->categories as $category)
                                    <span class="badge bg-secondary">{{ $category->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>Created</th>
                            <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            @if($product->images->count() > 1)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Images</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($product->images as $image)
                        <div class="col-md-3 mb-3">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="height: 150px; object-fit: cover; width: 100%;">
                                @if($image->is_primary)
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-1">Primary</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <div class="product-description">
                        {{ $product->description }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection