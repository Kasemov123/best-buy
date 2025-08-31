@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Shop</a></li>
            @if($product->categories->isNotEmpty())
            <li class="breadcrumb-item"><a href="{{ route('shop.index', ['category' => $product->categories->first()->slug]) }}">{{ $product->categories->first()->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @if($product->image)
                            <div class="carousel-item active">
                                <img src="{{ asset('storage/' . $product->image) }}" class="d-block w-100" alt="{{ $product->name }}">
                            </div>
                            @endif
                            
                            @foreach($product->images as $image)
                            <div class="carousel-item {{ !$product->image && $loop->first ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $image->image) }}" class="d-block w-100" alt="{{ $product->name }}">
                            </div>
                            @endforeach
                            
                            @if(!$product->image && $product->images->isEmpty())
                            <div class="carousel-item active">
                                <div class="bg-light p-5 text-center">
                                    <i class="fas fa-image fa-5x text-secondary"></i>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        @if(($product->image && $product->images->isNotEmpty()) || $product->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        @endif
                    </div>
                    
                    @if(($product->image && $product->images->isNotEmpty()) || $product->images->count() > 1)
                    <div class="row mt-3">
                        @if($product->image)
                        <div class="col-3 mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail" alt="{{ $product->name }}" data-bs-target="#productCarousel" data-bs-slide-to="0">
                        </div>
                        @endif
                        
                        @foreach($product->images as $key => $image)
                        <div class="col-3 mb-3">
                            <img src="{{ asset('storage/' . $image->image) }}" class="img-thumbnail" alt="{{ $product->name }}" data-bs-target="#productCarousel" data-bs-slide-to="{{ $product->image ? $key + 1 : $key }}">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Product Details -->
        <div class="col-md-6">
            <h1 class="mb-3">{{ $product->name }}</h1>
            
            <div class="mb-3">
                @if($product->sale_price)
                <span class="text-muted text-decoration-line-through fs-4">${{ number_format($product->price, 2) }}</span>
                <span class="text-danger fs-3 ms-2">${{ number_format($product->sale_price, 2) }}</span>
                <span class="badge bg-danger ms-2">Sale</span>
                @else
                <span class="fs-3">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            
            <div class="mb-3">
                <div class="d-flex align-items-center">
                    <div class="me-2">
                        @php
                            $avgRating = $product->reviews->avg('rating') ?? 0;
                            $roundedRating = round($avgRating * 2) / 2;
                        @endphp
                        
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $roundedRating)
                                <i class="fas fa-star text-warning"></i>
                            @elseif($i - 0.5 == $roundedRating)
                                <i class="fas fa-star-half-alt text-warning"></i>
                            @else
                                <i class="far fa-star text-warning"></i>
                            @endif
                        @endfor
                    </div>
                    <span>{{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }}</span>
                </div>
            </div>
            
            <div class="mb-3">
                <p>{{ $product->short_description }}</p>
            </div>
            
            <div class="mb-4">
                <span class="badge {{ $product->stock_quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                    @if($product->stock_quantity > 0)
                        In Stock ({{ $product->stock_quantity }} available)
                    @else
                        Out of Stock
                    @endif
                </span>
                
                @if($product->categories->isNotEmpty())
                <div class="mt-2">
                    <strong>Categories:</strong>
                    @foreach($product->categories as $category)
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="badge bg-secondary text-decoration-none">{{ $category->name }}</a>
                    @endforeach
                </div>
                @endif
                
                @if($product->tags->isNotEmpty())
                <div class="mt-2">
                    <strong>Tags:</strong>
                    @foreach($product->tags as $tag)
                    <span class="badge bg-info">{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            
            <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}">
                    </div>
                    <div class="col-md-8 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                        </button>
                        
                        @auth
                        @php
                            $userWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->first();
                            $inWishlist = $userWishlist ? $userWishlist->items()->where('product_id', $product->id)->exists() : false;
                        @endphp
                        @if($inWishlist)
                            <a href="{{ route('wishlist.remove', $product->id) }}" class="btn btn-danger" title="Remove from Wishlist">
                                <i class="fas fa-heart"></i>
                            </a>
                        @else
                            <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-outline-danger" title="Add to Wishlist">
                                <i class="far fa-heart"></i>
                            </a>
                        @endif
                        @endauth
                    </div>
                </div>
            </form>
            
            <div class="accordion" id="productAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingDescription">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDescription" aria-expanded="true" aria-controls="collapseDescription">
                            Description
                        </button>
                    </h2>
                    <div id="collapseDescription" class="accordion-collapse collapse show" aria-labelledby="headingDescription" data-bs-parent="#productAccordion">
                        <div class="accordion-body">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Customer Reviews</h3>
            
            @if($product->reviews->where('is_approved', true)->count() > 0)
                @foreach($product->reviews->where('is_approved', true) as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">{{ $review->title ?? 'Review' }}</h5>
                                <div class="mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                        </div>
                        <p class="card-text">{{ $review->review }}</p>
                        <footer class="blockquote-footer mt-2">By {{ $review->user->name }}</footer>
                    </div>
                </div>
                @endforeach
            @else
                <div class="alert alert-info">
                    No reviews yet. Be the first to review this product!
                </div>
            @endif
            
            @auth
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Write a Review</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('shop.review', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating</label>
                            <select class="form-select" id="rating" name="rating" required>
                                <option value="">Select Rating</option>
                                <option value="5">5 Stars - Excellent</option>
                                <option value="4">4 Stars - Very Good</option>
                                <option value="3">3 Stars - Good</option>
                                <option value="2">2 Stars - Fair</option>
                                <option value="1">1 Star - Poor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Give your review a title">
                        </div>
                        <div class="mb-3">
                            <label for="review" class="form-label">Review</label>
                            <textarea class="form-control" id="review" name="review" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-info mt-4">
                Please <a href="{{ route('login') }}">login</a> to write a review.
            </div>
            @endauth
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Related Products</h3>
            <div class="row">
                @foreach($relatedProducts as $relatedProduct)
                <div class="col-md-3 mb-4">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            @php
                                $relatedPrimaryImage = $relatedProduct->images->where('is_primary', true)->first() ?? $relatedProduct->images->first();
                            @endphp
                            @if($relatedPrimaryImage)
                            <img src="{{ asset('storage/' . $relatedPrimaryImage->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                            @else
                            <div class="bg-light p-4 text-center">
                                <i class="fas fa-image fa-3x text-secondary"></i>
                            </div>
                            @endif
                            @if($relatedProduct->sale_price)
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                            <p class="card-text text-truncate">{{ $relatedProduct->short_description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    @if($relatedProduct->sale_price)
                                    <span class="text-muted text-decoration-line-through">${{ number_format($relatedProduct->price, 2) }}</span>
                                    <span class="text-danger ms-2">${{ number_format($relatedProduct->sale_price, 2) }}</span>
                                    @else
                                    <span>${{ number_format($relatedProduct->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('shop.product', $relatedProduct->slug) }}" class="btn btn-sm btn-outline-secondary">View Details</a>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $relatedProduct->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary" {{ $relatedProduct->stock_quantity <= 0 ? 'disabled' : '' }}>Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Initialize product image thumbnails
    document.addEventListener('DOMContentLoaded', function() {
        const thumbnails = document.querySelectorAll('.img-thumbnail');
        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', function() {
                const carousel = new bootstrap.Carousel(document.getElementById('productCarousel'));
                carousel.to(index);
            });
        });
    });
</script>
@endpush
@endsection