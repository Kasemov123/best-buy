@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Category Details</h1>
        <div>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Categories
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>ID</th>
                            <td>{{ $category->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $category->name }}</td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td>{{ $category->slug }}</td>
                        </tr>
                        <tr>
                            <th>Parent</th>
                            <td>{{ $category->parent ? $category->parent->name : 'None' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($category->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $category->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $category->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    @if ($category->image)
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="img-fluid rounded">
                    @else
                        <div class="text-center p-5 bg-light rounded">
                            <i class="fas fa-image fa-5x text-secondary"></i>
                            <p class="mt-3">No image available</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <h4>Description</h4>
                <p>{{ $category->description ?? 'No description available.' }}</p>
            </div>

            <div class="mt-4">
                <h4>Products ({{ $category->products->count() }})</h4>
                @if ($category->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($category->products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>
                                            @php
                                                $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                                            @endphp
                                            @if ($primaryImage)
                                                <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $product->name }}" width="50">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        <td>${{ number_format($product->price, 2) }}</td>
                                        <td>
                                            @if ($product->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        No products in this category.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
