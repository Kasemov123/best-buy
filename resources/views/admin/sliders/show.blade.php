@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Slider Details</h1>
        <div>
            <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Sliders
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="text-center mb-4">
                @if ($slider->image)
                    <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}" class="img-fluid rounded">
                @else
                    <div class="p-5 bg-light rounded">
                        <i class="fas fa-image fa-5x text-secondary"></i>
                        <p class="mt-3">No image available</p>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>ID</th>
                            <td>{{ $slider->id }}</td>
                        </tr>
                        <tr>
                            <th>Title</th>
                            <td>{{ $slider->title }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $slider->description ?? 'No description' }}</td>
                        </tr>
                        <tr>
                            <th>Link</th>
                            <td>
                                @if ($slider->link)
                                    <a href="{{ $slider->link }}" target="_blank">{{ $slider->link }}</a>
                                @else
                                    No link
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>Button Text</th>
                            <td>{{ $slider->button_text ?? 'No button text' }}</td>
                        </tr>
                        <tr>
                            <th>Sort Order</th>
                            <td>{{ $slider->sort_order }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($slider->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $slider->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $slider->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Preview</h5>
        </div>
        <div class="card-body">
            <div class="position-relative">
                @if ($slider->image)
                    <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}" class="img-fluid rounded">
                    <div class="position-absolute top-50 start-50 translate-middle text-center text-white" style="max-width: 80%;">
                        <h2>{{ $slider->title }}</h2>
                        @if ($slider->description)
                            <p>{{ $slider->description }}</p>
                        @endif
                        @if ($slider->button_text)
                            <button class="btn btn-primary">{{ $slider->button_text }}</button>
                        @endif
                    </div>
                @else
                    <div class="p-5 bg-light rounded text-center">
                        <i class="fas fa-image fa-5x text-secondary"></i>
                        <p class="mt-3">No image available for preview</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection