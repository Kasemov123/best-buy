@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add Country</h1>
        <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Countries
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.countries.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Country Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Country Code (2 letters)</label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" maxlength="2" required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">ISO 3166-1 alpha-2 code (e.g., US for United States)</div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Create Country</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection