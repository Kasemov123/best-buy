@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Coupons</h1>
        <div>
            <a href="{{ route('admin.coupons.trashed') }}" class="btn btn-warning me-2">
                <i class="fas fa-trash"></i> Trash ({{ $trashedCount }})
            </a>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Coupon
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Usage</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coupons as $coupon)
                            <tr>
                                <td>{{ $coupon->id }}</td>
                                <td><strong>{{ $coupon->code }}</strong></td>
                                <td>{{ ucfirst($coupon->type) }}</td>
                                <td>
                                    @if ($coupon->type == 'percentage')
                                        {{ $coupon->value }}%
                                    @else
                                        ${{ number_format($coupon->value, 2) }}
                                    @endif
                                </td>
                                <td>
                                    {{ $coupon->used_times }}
                                    @if ($coupon->max_uses)
                                        / {{ $coupon->max_uses }}
                                    @endif
                                </td>
                                <td>
                                    @if ($coupon->starts_at && $coupon->expires_at)
                                        {{ $coupon->starts_at->format('M d, Y') }} - {{ $coupon->expires_at->format('M d, Y') }}
                                    @elseif ($coupon->starts_at)
                                        From {{ $coupon->starts_at->format('M d, Y') }}
                                    @elseif ($coupon->expires_at)
                                        Until {{ $coupon->expires_at->format('M d, Y') }}
                                    @else
                                        No limit
                                    @endif
                                </td>
                                <td>
                                    @if ($coupon->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.coupons.show', $coupon) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Are you sure you want to move this coupon to trash?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No coupons found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $coupons->links() }}
            </div>
        </div>
    </div>
</div>
@endsection