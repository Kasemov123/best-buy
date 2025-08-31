@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Checkout</h1>
    
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <!-- Billing Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Billing Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="billing_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('billing_name') is-invalid @enderror" id="billing_name" name="billing_name" value="{{ old('billing_name', auth()->user()->name) }}" required>
                                @error('billing_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('billing_email') is-invalid @enderror" id="billing_email" name="billing_email" value="{{ old('billing_email', auth()->user()->email) }}" required>
                                @error('billing_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('billing_phone') is-invalid @enderror" id="billing_phone" name="billing_phone" value="{{ old('billing_phone', auth()->user()->profile->phone ?? '') }}" required>
                                @error('billing_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('billing_address') is-invalid @enderror" id="billing_address" name="billing_address" value="{{ old('billing_address', auth()->user()->profile->address ?? '') }}" required>
                                @error('billing_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_state_id" class="form-label">State/City</label>
                                <select class="form-select @error('billing_state_id') is-invalid @enderror" id="billing_state_id" name="billing_state_id" required>
                                    <option value="">Select State/City</option>
                                </select>
                                @error('billing_state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_zipcode" class="form-label">Zip Code</label>
                                <input type="text" class="form-control @error('billing_zipcode') is-invalid @enderror" id="billing_zipcode" name="billing_zipcode" value="{{ old('billing_zipcode', auth()->user()->profile->postal_code ?? '') }}" required>
                                @error('billing_zipcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="billing_country" class="form-label">Country</label>
                                <select class="form-select @error('billing_country_id') is-invalid @enderror" id="billing_country" name="billing_country_id" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('billing_country_id') == $country->id || (auth()->user()->profile && auth()->user()->profile->country_id == $country->id) ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
@error('billing_country_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Information -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Shipping Information</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="same_as_billing">
                            <label class="form-check-label" for="same_as_billing">
                                Same as billing
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="shipping_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('shipping_name') is-invalid @enderror" id="shipping_name" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" required>
                                @error('shipping_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('shipping_email') is-invalid @enderror" id="shipping_email" name="shipping_email" value="{{ old('shipping_email', auth()->user()->email) }}" required>
                                @error('shipping_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('shipping_phone') is-invalid @enderror" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->profile->phone ?? '') }}" required>
                                @error('shipping_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('shipping_address') is-invalid @enderror" id="shipping_address" name="shipping_address" value="{{ old('shipping_address', auth()->user()->profile->address ?? '') }}" required>
                                @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_state_id" class="form-label">State/City</label>
                                <select class="form-select @error('shipping_state_id') is-invalid @enderror" id="shipping_state_id" name="shipping_state_id" required>
                                    <option value="">Select State/City</option>
                                </select>
                                @error('shipping_state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_zipcode" class="form-label">Zip Code</label>
                                <input type="text" class="form-control @error('shipping_zipcode') is-invalid @enderror" id="shipping_zipcode" name="shipping_zipcode" value="{{ old('shipping_zipcode', auth()->user()->profile->postal_code ?? '') }}" required>
                                @error('shipping_zipcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_country" class="form-label">Country</label>
                                <select class="form-select @error('shipping_country_id') is-invalid @enderror" id="shipping_country" name="shipping_country_id" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('shipping_country_id') == $country->id || (auth()->user()->profile && auth()->user()->profile->country_id == $country->id) ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
@error('shipping_country_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($shippingMethods as $method)
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="shipping_method" id="shipping_method_{{ $method->id }}" value="{{ $method->id }}" {{ $loop->first ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="shipping_method_{{ $method->id }}">
                                        <strong>{{ $method->name }}</strong> - ${{ number_format($method->price, 2) }}
                                        @if($method->description)
                                        <p class="text-muted small mb-0">{{ $method->description }}</p>
                                        @endif
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($paymentMethods as $method)
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_method_{{ $method->id }}" value="{{ $method->id }}" {{ $loop->first ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="payment_method_{{ $method->id }}">
                                        <strong>{{ $method->name }}</strong>
                                        @if($method->description)
                                        <p class="text-muted small mb-0">{{ $method->description }}</p>
                                        @endif
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Order Notes -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Notes</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes about your order, e.g. special notes for delivery</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tbody>
                                    @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->images->count() > 0)
                                                <img src="{{ asset('storage/' . $item->product->images->first()->image) }}" alt="{{ $item->product->name }}" class="img-thumbnail me-2" style="width: 40px;">
                                                @else
                                                <div class="bg-light text-center me-2" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-image text-secondary" style="line-height: 40px;"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <small>{{ $item->product->name }} x {{ $item->quantity }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <hr>
                        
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
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="shipping-cost">$0.00</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong id="total-amount">${{ number_format($cart->getTotal(), 2) }}</strong>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">Place Order</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Same as billing checkbox
        const sameAsBillingCheckbox = document.getElementById('same_as_billing');
        
        // Country change handlers
        const billingCountry = document.getElementById('billing_country');
        const shippingCountry = document.getElementById('shipping_country');
        const billingStateSelect = document.getElementById('billing_state_id');
        const shippingStateSelect = document.getElementById('shipping_state_id');
        
        // Load states when country changes
        function loadStates(countryId, stateSelect) {
            fetch(`/checkout/states?country_id=${countryId}`)
                .then(response => response.json())
                .then(states => {
                    stateSelect.innerHTML = '<option value="">Select State/City</option>';
                    states.forEach(state => {
                        const option = document.createElement('option');
                        option.value = state.id;
                        option.textContent = state.name;
                        stateSelect.appendChild(option);
                    });
                });
        }
        
        // Event listeners for country changes
        billingCountry.addEventListener('change', function() {
            loadStates(this.value, billingStateSelect);
        });
        
        shippingCountry.addEventListener('change', function() {
            loadStates(this.value, shippingStateSelect);
        });
        
        sameAsBillingCheckbox.addEventListener('change', function() {
            if (this.checked) {
                // Copy billing info to shipping
                document.getElementById('shipping_name').value = document.getElementById('billing_name').value;
                document.getElementById('shipping_email').value = document.getElementById('billing_email').value;
                document.getElementById('shipping_phone').value = document.getElementById('billing_phone').value;
                document.getElementById('shipping_address').value = document.getElementById('billing_address').value;
                document.getElementById('shipping_zipcode').value = document.getElementById('billing_zipcode').value;
                document.getElementById('shipping_country').value = document.getElementById('billing_country').value;
                
                // Trigger change event to load states
                const event = new Event('change');
                document.getElementById('shipping_country').dispatchEvent(event);
                
                // Wait for states to load then set the selected state
                setTimeout(function() {
                    document.getElementById('shipping_state_id').value = document.getElementById('billing_state_id').value;
                }, 500);
            }
        });
        
        // Initialize states for default countries
        if (billingCountry.value) {
            loadStates(billingCountry.value, billingStateSelect);
        }
        
        if (shippingCountry.value) {
            loadStates(shippingCountry.value, shippingStateSelect);
        }
        
        // Update shipping cost and total
        const shippingMethodRadios = document.querySelectorAll('input[name="shipping_method"]');
        const shippingCostElement = document.getElementById('shipping-cost');
        const totalAmountElement = document.getElementById('total-amount');
        const subtotal = {{ $cart->getSubtotal() }};
        const discount = {{ $cart->getDiscount() }};
        
        shippingMethodRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const shippingMethodId = this.value;
                
                // Get shipping cost based on selected method
                @foreach($shippingMethods as $method)
                if (shippingMethodId == {{ $method->id }}) {
                    const shippingCost = {{ $method->price }};
                    shippingCostElement.textContent = '$' + shippingCost.toFixed(2);
                    
                    // Update total
                    const total = subtotal - discount + shippingCost;
                    totalAmountElement.textContent = '$' + total.toFixed(2);
                }
                @endforeach
            });
        });
        
        // Trigger change event on the first shipping method to initialize
        if (shippingMethodRadios.length > 0) {
            shippingMethodRadios[0].dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection