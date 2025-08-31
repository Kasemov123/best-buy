@extends('layouts.frontend')

@section('content')
<!-- Hero Slider Section -->
@if($sliders->count() > 0)
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($sliders as $key => $slider)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $key + 1 }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset($slider->image) }}" class="d-block w-100" alt="{{ $slider->title }}">
            <div class="carousel-caption d-none d-md-block">
                <h2>{{ $slider->title }}</h2>
                <p>{{ $slider->description }}</p>
                @if($slider->button_text && $slider->link)
                <a href="{{ $slider->link }}" class="btn btn-primary">{{ $slider->button_text }}</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
@else
<!-- Fallback Hero Section -->
<div class="hero-section py-5 text-center">
    <div class="container">
        <h1>Welcome to Our Store</h1>
        <p class="lead">Discover amazing products at great prices</p>
        <a href="{{ route('shop.index') }}" class="btn btn-primary">Shop Now</a>
    </div>
</div>
@endif

<!-- Featured Categories -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row">
            @forelse($categories as $category)
            <div class="col-md-4 col-lg-2 mb-4">
                <div class="card h-100">
                    @if($category->image)
                    <img src="{{ asset($category->image) }}" class="card-img-top" alt="{{ $category->name }}">
                    @else
                    <div class="bg-light p-4 text-center">
                        <i class="fas fa-folder fa-3x text-secondary"></i>
                    </div>
                    @endif
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="btn btn-outline-primary btn-sm">View Products</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No categories found.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row">
            @forelse($featuredProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        @if($product->images->count() > 0)
                        <img src="{{ asset('storage/' . $product->images->first()->image) }}" class="card-img-top" alt="{{ $product->name }}">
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
                            <div class="btn-group">
                                <a href="{{ route('shop.product', $product->slug) }}" class="btn btn-sm btn-outline-secondary me-2">View</a>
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
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No featured products found.</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">New Arrivals</h2>
        <div class="row">
            @forelse($newArrivals as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        @if($product->images->count() > 0)
                        <img src="{{ asset('storage/' . $product->images->first()->image) }}" class="card-img-top" alt="{{ $product->name }}">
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
                            <div class="btn-group">
                                <a href="{{ route('shop.product', $product->slug) }}" class="btn btn-sm btn-outline-secondary">View</a>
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
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No new products found.</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">View All Products</a>
        </div>
    </div>
</section>


@endsection
