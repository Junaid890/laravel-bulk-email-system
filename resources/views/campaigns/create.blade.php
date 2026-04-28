@extends('layouts.app')

@section('title', 'Create Campaign - Bulk Email System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Create New Campaign</h2>
    <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card p-4">
    <form action="{{ route('campaigns.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Summer Sale 2025" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="type" class="form-label">Campaign Type <span class="text-danger">*</span></label>
                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                    <option value="new_arrival" {{ old('type') === 'new_arrival' ? 'selected' : '' }}>New Arrival</option>
                    <option value="sale" {{ old('type') === 'sale' ? 'selected' : '' }}>Sale / Discount</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="subject" class="form-label">Email Subject <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" placeholder="e.g., Check out our new arrivals!" required>
            @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Email Content <span class="text-danger">*</span></label>
            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10" placeholder="Write your email content here... You can use HTML tags for formatting." required>{{ old('content') }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">You can use HTML tags for rich formatting.</small>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Create Campaign
        </button>
    </form>
</div>
@endsection
