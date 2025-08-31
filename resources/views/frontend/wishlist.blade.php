@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">My Wishlist</h1>
    
    @if($wishlist->count() > 0)
    <div class="row">
        @foreach($wishlist as $item)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <div class="position-relative">
                    @php
                        $primaryImage = $item->product->images->where('is_primary', true)->first() ?? $item->product->images->first();
                    @endphp
                    @if($primaryImage)
                    <img src="{{ asset('storage/' . $primaryImage->image) }}" class="card-img-top" alt="{{ $item->product->name }}">
                    @else
                    <div class="bg-light p-4 text-center">
                        <i class="fas fa-image fa-3x text-secondary"></i>
                    </div>
                    @endif
                    @if($item->product->sale_price)
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                    @endif
                    @if(!$item->product->inventory || $item->product->inventory->quantity <= 0)
                    <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Out of Stock</span>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $item->product->name }}</h5>
                    <p class="card-text text-truncate">{{ $item->product->short_description }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($item->product->sale_price)
                            <span class="text-muted text-decoration-line-through">${{ number_format($item->product->price, 2) }}</span>
                            <span class="text-danger ms-2">${{ number_format($item->product->sale_price, 2) }}</span>
                            @else
                            <span>${{ number_format($item->product->price, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('shop.product', $item->product->slug) }}" class="btn btn-sm btn-outline-secondary">View Details</a>
                        <div class="btn-group">
                            @if(!$item->product->inventory || $item->product->inventory->quantity <= 0)
                                <span class="btn btn-sm btn-secondary disabled">Out of Stock</span>
                            @else
                                <a href="{{ route('wishlist.move-to-cart', $item->product_id) }}" class="btn btn-sm btn-primary">Add to Cart</a>
                            @endif
                            <a href="{{ route('wishlist.remove', $item->product_id) }}" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-heart fa-5x text-muted"></i>
        </div>
        <h3>Your wishlist is empty</h3>
        <p class="text-muted">Looks like you haven't added any products to your wishlist yet.</p>
        <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3">Start Shopping</a>
    </div>
    @endif
</div>
@endsection