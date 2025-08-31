@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Order #{{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($item->product && $item->product->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $item->product->images->first()->image) }}" alt="{{ $item->product_name }}" class="me-2" width="50">
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product_name }}</strong>

                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end">Subtotal:</td>
                                    <td>${{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                @if ($order->discount > 0)
                                    <tr>
                                        <td colspan="3" class="text-end">Discount:</td>
                                        <td>-${{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="text-end">Shipping:</td>
                                    <td>${{ number_format($order->shipping, 2) }}</td>
                                </tr>
                                @if ($order->tax > 0)
                                    <tr>
                                        <td colspan="3" class="text-end">Tax:</td>
                                        <td>${{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Billing Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ $order->billing_name }}</p>
                            <p><strong>Email:</strong> {{ $order->billing_email }}</p>
                            <p><strong>Phone:</strong> {{ $order->billing_phone }}</p>
                            <p><strong>Address:</strong> {{ $order->billing_address }}</p>
                            <p><strong>City:</strong> {{ $order->billing_city }}</p>
                            <p><strong>State:</strong> {{ $order->billingState ? $order->billingState->name : 'N/A' }}</p>
                            <p><strong>Zip Code:</strong> {{ $order->billing_zipcode }}</p>
                            <p><strong>Country:</strong> {{ $order->billingCountry ? $order->billingCountry->name : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Shipping Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ $order->shipping_name }}</p>
                            <p><strong>Email:</strong> {{ $order->shipping_email }}</p>
                            <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                            <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>City:</strong> {{ $order->shipping_city }}</p>
                            <p><strong>State:</strong> {{ $order->shippingState ? $order->shippingState->name : 'N/A' }}</p>
                            <p><strong>Zip Code:</strong> {{ $order->shipping_zipcode }}</p>
                            <p><strong>Country:</strong> {{ $order->shippingCountry ? $order->shippingCountry->name : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($order->notes)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Notes</h5>
                    </div>
                    <div class="card-body">
                        <p>{{ $order->notes }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i:s') }}</p>
                    <p><strong>Customer:</strong> {{ $order->user ? $order->user->name : 'Guest' }}</p>
                    <p><strong>Payment Method:</strong> {{ $order->paymentMethod ? $order->paymentMethod->name : 'N/A' }}</p>
                    <p><strong>Shipping Method:</strong> {{ $order->shippingMethod ? $order->shippingMethod->name : 'N/A' }}</p>
                    
                    @if ($order->coupon)
                        <p>
                            <strong>Coupon:</strong> {{ $order->coupon->code }}
                            ({{ $order->coupon->type == 'percentage' ? $order->coupon->value . '%' : '$' . number_format($order->coupon->value, 2) }} off)
                        </p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Payment Status</label>
                            <select class="form-select" id="payment_status" name="payment_status" required>
                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </form>
                    

                </div>
            </div>


        </div>
    </div>
</div>
@endsection