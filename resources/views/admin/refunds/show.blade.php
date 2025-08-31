@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Refund Details</h1>
        <a href="{{ route('admin.orders.show', $refund->order_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Order
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Refund Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Refund ID:</div>
                        <div class="col-md-8">{{ $refund->id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Order Number:</div>
                        <div class="col-md-8">
                            <a href="{{ route('admin.orders.show', $refund->order_id) }}">
                                {{ $refund->order->order_number }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Amount:</div>
                        <div class="col-md-8">${{ number_format($refund->amount, 2) }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Status:</div>
                        <div class="col-md-8">
                            @if($refund->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($refund->status == 'processed')
                                <span class="badge bg-success">Processed</span>
                            @elseif($refund->status == 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Reason:</div>
                        <div class="col-md-8">{{ $refund->reason }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Date:</div>
                        <div class="col-md-8">{{ $refund->created_at->format('M d, Y H:i:s') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Transaction ID:</div>
                        <div class="col-md-8">{{ $refund->refund_transaction_id ?? 'N/A' }}</div>
                    </div>
                    @if($refund->notes)
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Notes:</div>
                        <div class="col-md-8">{{ $refund->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            @if($refund->items)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Refunded Items</h5>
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
                                @foreach($refund->order->items as $item)
                                    @if(in_array($item->id, $refund->items))
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    @if($refund->order->user)
                        <p><strong>Name:</strong> {{ $refund->order->user->name }}</p>
                        <p><strong>Email:</strong> {{ $refund->order->user->email }}</p>
                    @else
                        <p><strong>Name:</strong> {{ $refund->order->billing_name }}</p>
                        <p><strong>Email:</strong> {{ $refund->order->billing_email }}</p>
                    @endif
                    <p><strong>Phone:</strong> {{ $refund->order->billing_phone }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Total:</strong> ${{ number_format($refund->order->total, 2) }}</p>
                    <p><strong>Refunded Amount:</strong> ${{ number_format($refund->amount, 2) }}</p>
                    <p><strong>Refund Date:</strong> {{ $refund->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection