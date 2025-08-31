@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tags</h1>
        <div>
            <a href="{{ route('admin.tags.trashed') }}" class="btn btn-warning me-2">
                <i class="fas fa-trash"></i> Trash ({{ $trashedCount }})
            </a>
            <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Tag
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
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Products Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tags as $tag)
                            <tr>
                                <td>{{ $tag->id }}</td>
                                <td>{{ $tag->name }}</td>
                                <td><code>{{ $tag->slug }}</code></td>
                                <td>{{ $tag->products->count() }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Are you sure you want to move this tag to trash?');">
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
                                <td colspan="5" class="text-center">No tags found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $tags->links() }}
            </div>
        </div>
    </div>
</div>
@endsection