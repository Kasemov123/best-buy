@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <h1 class="me-3">Inventory Management</h1>
            @if(request('search'))
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary btn-sm">Clear Filter</a>
            @endif
        </div>
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="d-flex">
            <input type="text" class="form-control me-2" name="search" value="{{ request('search') }}" placeholder="Search products..." style="width: 250px;">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.inventory.update') }}" method="POST">
                @csrf
                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @php
                                            $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                                        @endphp
                                        @if($primaryImage)
                                            <img src="{{ asset('storage/' . $primaryImage->image) }}" alt="{{ $product->name }}" width="50">
                                        @else
                                            <div class="bg-light text-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-secondary" style="line-height: 50px;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                    <td>
                                        <input type="hidden" name="products[{{ $loop->index }}][id]" value="{{ $product->id }}">
                                        <input type="number" class="form-control" name="products[{{ $loop->index }}][stock_quantity]" value="{{ $product->inventory ? $product->inventory->quantity : 0 }}" min="0">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <div class="d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Inventory</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection