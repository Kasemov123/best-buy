@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <!-- Search -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Search Products</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('shop.index') }}" method="GET">
                        @if(request()->has('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request()->has('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        @if(request()->has('min_price'))
                        <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                        @endif
                        @if(request()->has('max_price'))
                        <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                        @endif
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search products...">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Categories -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Categories</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="text-decoration-none text-dark">
                                {{ $category->name }}
                            </a>
                            <span class="badge bg-primary rounded-pill">
                                {{ $category->products->count() }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Price Filter -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Filter by Price</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('shop.index') }}" method="GET">
                        @if(request()->has('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request()->has('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <div class="mb-3">
                            <label for="min_price" class="form-label">Min Price</label>
                            <input type="number" class="form-control" id="min_price" name="min_price" value="{{ request('min_price', 0) }}" min="0" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label for="max_price" class="form-label">Max Price</label>
                            <input type="number" class="form-control" id="max_price" name="max_price" value="{{ request('max_price', 1000) }}" min="0" step="0.01">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Sort Options -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <h1 class="me-3">Products</h1>
                    @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'sort']))
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-sm">Clear Filters</a>
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Sort By
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                        <li><a class="dropdown-item {{ request('sort') == 'newest' ? 'active' : '' }}" href="{{ route('shop.index', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}">Newest</a></li>
                        <li><a class="dropdown-item {{ request('sort') == 'price_asc' ? 'active' : '' }}" href="{{ route('shop.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}">Price: Low to High</a></li>
                        <li><a class="dropdown-item {{ request('sort') == 'price_desc' ? 'active' : '' }}" href="{{ route('shop.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}">Price: High to Low</a></li>
                        <li><a class="dropdown-item {{ request('sort') == 'name_asc' ? 'active' : '' }}" href="{{ route('shop.index', array_merge(request()->except('sort'), ['sort' => 'name_asc'])) }}">Name: A to Z</a></li>
                    </ul>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            @php
                                $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                            @endphp
                            @if($primaryImage)
                            <img src="{{ asset('storage/' . $primaryImage->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            @else
                            <div class="bg-light p-4 text-center">
                                <i class="fas fa-image fa-3x text-secondary"></i>
                            </div>
                            @endif
                            @if($product->sale_price)
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                            @endif
                            @if($product->stock_quantity <= 0)
                            <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Out of Stock</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-truncate">{{ $product->short_description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    @if($product->sale_price)
                                    <span class="text-muted text-decoration-line-through">${{ number_format($product->price, 2) }}</span>
                                    <span class="text-danger ms-2">${{ number_format($product->sale_price, 2) }}</span>
                                    @else
                                    <span>${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('shop.product', $product->slug) }}" class="btn btn-sm btn-outline-secondary">View Details</a>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <h3>No products found</h3>
                    <p>Try adjusting your search or filter to find what you're looking for.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $products->appends(request()->except('page'))->links() }}
            </div>
        </div>
    </div>
</div>
@endsection