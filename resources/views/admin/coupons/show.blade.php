@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Coupon Details</h1>
        <div>
            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Coupons
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Coupon Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>ID</th>
                            <td>{{ $coupon->id }}</td>
                        </tr>
                        <tr>
                            <th>Code</th>
                            <td><strong>{{ $coupon->code }}</strong></td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>{{ ucfirst($coupon->type) }}</td>
                        </tr>
                        <tr>
                            <th>Value</th>
                            <td>
                                @if ($coupon->type == 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    ${{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Minimum Order Amount</th>
                            <td>
                                @if ($coupon->min_order_amount)
                                    ${{ number_format($coupon->min_order_amount, 2) }}
                                @else
                                    No minimum
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>Usage</th>
                            <td>
                                {{ $coupon->used_times }}
                                @if ($coupon->max_uses)
                                    / {{ $coupon->max_uses }}
                                @else
                                    (Unlimited)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Start Date</th>
                            <td>
                                @if ($coupon->starts_at)
                                    {{ $coupon->starts_at->format('M d, Y') }}
                                @else
                                    No start date
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Expiry Date</th>
                            <td>
                                @if ($coupon->expires_at)
                                    {{ $coupon->expires_at->format('M d, Y') }}
                                @else
                                    No expiry date
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($coupon->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $coupon->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $coupon->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Coupon Status</h5>
        </div>
        <div class="card-body">
            <div class="alert {{ $coupon->isValid() ? 'alert-success' : 'alert-danger' }}">
                @if ($coupon->isValid())
                    <i class="fas fa-check-circle"></i> This coupon is currently valid and can be used.
                @else
                    <i class="fas fa-times-circle"></i> This coupon is not valid.
                    <ul class="mb-0 mt-2">
                        @if (!$coupon->is_active)
                            <li>The coupon is inactive.</li>
                        @endif
                        
                        @if ($coupon->max_uses && $coupon->used_times >= $coupon->max_uses)
                            <li>The coupon has reached its maximum usage limit.</li>
                        @endif
                        
                        @if ($coupon->starts_at && $coupon->starts_at->isFuture())
                            <li>The coupon is not yet active (starts on {{ $coupon->starts_at->format('M d, Y') }}).</li>
                        @endif
                        
                        @if ($coupon->expires_at && $coupon->expires_at->isPast())
                            <li>The coupon has expired (expired on {{ $coupon->expires_at->format('M d, Y') }}).</li>
                        @endif
                    </ul>
                @endif
            </div>
        </div>
    </div>

    @if ($coupon->orders->count() > 0)
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Orders Using This Coupon</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Discount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($coupon->orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name ?? $order->billing_name }}</td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>${{ number_format($order->discount, 2) }}</td>
                                <td>
                                    @if ($order->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif ($order->status == 'processing')
                                        <span class="badge bg-info">Processing</span>
                                    @elseif ($order->status == 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif ($order->status == 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection