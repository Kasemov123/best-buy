@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">My Account</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
                    <a href="{{ route('user.orders') }}" class="list-group-item list-group-item-action">My Orders</a>
                    <a href="{{ route('user.reviews') }}" class="list-group-item list-group-item-action active">My Reviews</a>
                    <a href="{{ route('user.profile.edit') }}" class="list-group-item list-group-item-action">Edit Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action text-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9">
            <h2 class="mb-4">My Reviews</h2>
            
            @if($reviews->count() > 0)
            <div class="row">
                @foreach($reviews as $review)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $review->title ?? 'Review' }}</h5>
                            <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                            </div>
                            
                            <p class="card-text">{{ $review->review }}</p>
                            
                            <div class="d-flex align-items-center mt-3">
                                <div class="me-3">
                                    @php
                                        $primaryImage = $review->product && $review->product->images ? ($review->product->images->where('is_primary', true)->first() ?? $review->product->images->first()) : null;
                                    @endphp
                                    @if($primaryImage)
                                    <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $review->product->name }}" class="img-thumbnail" style="width: 60px;">
                                    @else
                                    <div class="bg-light text-center" style="width: 60px; height: 60px;">
                                        <i class="fas fa-image text-secondary" style="line-height: 60px;"></i>
                                    </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $review->product->name ?? 'Product' }}</h6>
                                    <a href="{{ route('shop.product', $review->product->slug) }}" class="btn btn-sm btn-outline-primary mt-2">View Product</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>
            @else
            <div class="alert alert-info">
                <p class="mb-0">You haven't written any reviews yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection