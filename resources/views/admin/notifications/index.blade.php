@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Notifications</h1>
        <a href="{{ route('admin.notifications.mark-all-read') }}" class="btn btn-secondary">
            <i class="fas fa-check-double"></i> Mark All as Read
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($notifications->count() > 0)
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <a href="{{ route('admin.notifications.mark-read', $notification) }}" 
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
                    No notifications found.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection