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
                    <a href="{{ route('user.notifications') }}" class="list-group-item list-group-item-action active">Notifications</a>
                    <a href="{{ route('user.reviews') }}" class="list-group-item list-group-item-action">My Reviews</a>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>My Notifications</h2>
                <a href="{{ route('user.notifications.mark-all-read') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-check-double"></i> Mark All as Read
                </a>
            </div>
            
            @if($notifications->count() > 0)
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <a href="{{ route('notifications.mark-read', $notification) }}" 
                           class="list-group-item list-group-item-action {{ $notification->is_read ? '' : 'list-group-item-primary' }}">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</h5>
                                <small>{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">{{ $notification->message }}</p>
                            @if(!$notification->is_read)
                                <span class="badge bg-primary">New</span>
                            @endif
                        </a>
                    @endforeach
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    You don't have any notifications yet.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection