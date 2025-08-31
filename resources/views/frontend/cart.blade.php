@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Shopping Cart</h1>

    @if($cart->items->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('cart.update') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @php
                                                    $primaryImage = $item->product->images->where('is_primary', true)->first() ?? $item->product->images->first();
                                                @endphp
                                                @if($primaryImage)
                                                <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $item->product->name }}" class="img-thumbnail me-3" style="width: 60px;">
                                                @else
                                                <div class="bg-light text-center me-3" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-image text-secondary" style="line-height: 60px;"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0">{{ $item->product->name }}</h6>

                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>
                                            <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                                            <input type="number" name="items[{{ $loop->index }}][quantity]" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}" class="form-control form-control-sm" style="width: 70px;">
                                        </td>
                                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        <td>
                                            <a href="{{ route('cart.remove', $item->id) }}" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                        </a>
                        <div>
                            <a href="{{ route('cart.clear') }}" class="btn btn-outline-danger me-2">Clear Cart</a>
                            <button type="submit" class="btn btn-primary">Update Cart</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
                <!-- Coupon Code -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Coupon Code</h5>
                    </div>
                    <div class="card-body">
                        @if($cart->coupon)
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $cart->coupon->code }}</strong> applied!
                                <br>
                                <small>
                                    @if($cart->coupon->type == 'percentage')
                                    {{ $cart->coupon->value }}% off
                                    @else
                                    ${{ number_format($cart->coupon->value, 2) }} off <!-- p 20% || 20.00-->
                                    @endif
                                </small>
                            </div>
                            <a href="{{ route('cart.coupon.remove') }}" class="btn btn-sm btn-outline-danger">Remove</a>
                        </div>
                        @else
                        <form action="/cart/coupon" method="POST">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" placeholder="Enter coupon code" required>
                                <button type="submit" class="btn btn-outline-secondary">Apply</button>
                            </div>
                            @error('code')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Cart Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>${{ number_format($cart->getSubtotal(), 2) }}</span>
                        </div>

                        @if($cart->coupon)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount:</span>
                            <span>-${{ number_format($cart->getDiscount(), 2) }}</span>
                        </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>${{ number_format($cart->getTotal(), 2) }}</strong>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-success w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-5x text-muted"></i>
        </div>
        <h3>Your cart is empty</h3>
        <p class="text-muted">Looks like you haven't added any products to your cart yet.</p>
        <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3">Start Shopping</a>
    </div>
    @endif
</div>
@endsection
