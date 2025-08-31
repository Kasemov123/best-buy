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
                    <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action active">Dashboard</a>
                    <a href="{{ route('user.orders') }}" class="list-group-item list-group-item-action">My Orders</a>
                    <a href="{{ route('user.reviews') }}" class="list-group-item list-group-item-action">My Reviews</a>
                    <a href="{{ route('user.notifications') }}" class="list-group-item list-group-item-action position-relative">
                        Notifications
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="position-absolute top-50 end-0 translate-middle-y badge rounded-pill bg-danger me-2">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </a>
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
            <h2 class="mb-4">Dashboard</h2>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Account Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Member Since:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                            <a href="{{ route('user.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="card-body">
                            @if($recentOrders->count() > 0)
                            <div class="list-group">
                                @foreach($recentOrders as $order)
                                <a href="{{ route('user.orders.show', $order->order_number) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Order #{{ $order->order_number }}</h6>
                                        <small>{{ $order->created_at->format('M d') }}</small>
                                    </div>
                                    <p class="mb-1">${{ number_format($order->total, 2) }}</p>
                                    <small class="text-muted">
                                        <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'cancelled' ? 'bg-danger' : 'bg-warning') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </small>
                                </a>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('user.orders') }}" class="btn btn-outline-primary btn-sm">View All Orders</a>
                            </div>
                            @else
                            <p class="mb-0">You haven't placed any orders yet.</p>
                            <div class="mt-3">
                                <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm">Start Shopping</a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection