@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Process Refund</h1>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Order
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Refund Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.refunds.store', $order) }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Refund Amount ($)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $maxRefundable) }}" min="0.01" max="{{ $maxRefundable }}" required>
                            </div>
                            <small class="form-text text-muted">Maximum refundable amount: ${{ number_format($maxRefundable, 2) }}</small>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Refund</label>
                            <select class="form-select @error('reason') is-invalid @enderror" id="reason" name="reason" required>
                                <option value="">Select a reason</option>
                                <option value="Customer request">Customer request</option>
                                <option value="Product damaged">Product damaged</option>
                                <option value="Wrong item shipped">Wrong item shipped</option>
                                <option value="Item not as described">Item not as described</option>
                                <option value="Order canceled">Order canceled</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Items to Refund</label>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width: 40px;"></th>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input item-checkbox" type="checkbox" name="items[]" value="{{ $item->id }}" id="item-{{ $item->id }}">
                                                    </div>
                                                </td>
                                                <td>{{ $item->product_name }}</td>
                                                <td>${{ number_format($item->price, 2) }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>${{ number_format($item->subtotal, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="restock" name="restock" value="1" checked>
                                <label class="form-check-label" for="restock">
                                    Restock items to inventory
                                </label>
                                <small class="form-text text-muted d-block">Check this if the items are being returned to inventory.</small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Process Refund</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                    <p><strong>Customer:</strong> {{ $order->user ? $order->user->name : 'Guest' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                    <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                    <hr>
                    <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal, 2) }}</p>
                    @if($order->discount > 0)
                        <p><strong>Discount:</strong> -${{ number_format($order->discount, 2) }}</p>
                    @endif
                    <p><strong>Shipping:</strong> ${{ number_format($order->shipping, 2) }}</p>
                    @if($order->tax > 0)
                        <p><strong>Tax:</strong> ${{ number_format($order->tax, 2) }}</p>
                    @endif
                    <p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>
                    
                    @if($order->refunds->count() > 0)
                        <hr>
                        <h6>Previous Refunds</h6>
                        @foreach($order->refunds as $refund)
                            <div class="d-flex justify-content-between">
                                <span>{{ $refund->created_at->format('M d, Y') }}</span>
                                <span>${{ number_format($refund->amount, 2) }}</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Remaining:</strong>
                            <strong>${{ number_format($maxRefundable, 2) }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const amountInput = document.getElementById('amount');
        
        // Calculate total when checkboxes are clicked
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', calculateSelectedTotal);
        });
        
        function calculateSelectedTotal() {
            let total = 0;
            itemCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const row = checkbox.closest('tr');
                    const itemTotal = parseFloat(row.querySelector('td:last-child').textContent.replace('$', '').replace(',', ''));
                    total += itemTotal;
                }
            });
            
            // Cap at max refundable
            const maxRefundable = {{ $maxRefundable }};
            total = Math.min(total, maxRefundable);
            
            if (total > 0) {
                amountInput.value = total.toFixed(2);
            }
        }
    });
</script>
@endpush
@endsection