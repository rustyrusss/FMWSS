@extends('layouts.app')

@section('title', 'Add Department')
@section('subtitle', 'Create a new department')

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('departments.store') }}">
        @csrf

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Department Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., College of Computer Studies" class="form-input">
                        @error('name')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Code *</label>
                        <input type="text" name="code" value="{{ old('code') }}" required placeholder="e.g., CCS" class="form-input">
                        @error('code')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-input" placeholder="Brief description of the department...">{{ old('description') }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Min Hours per Faculty *</label>
                        <input type="number" name="min_hours_per_faculty" value="{{ old('min_hours_per_faculty', 12) }}" min="1" required class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Max Hours per Faculty *</label>
                        <input type="number" name="max_hours_per_faculty" value="{{ old('max_hours_per_faculty', 21) }}" min="1" required class="form-input">
                    </div>
                </div>
                <p style="font-size: 12px; color: #6b7280; margin: -12px 0 0 0;">These values define the optimal workload range for faculty in this department</p>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('departments.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Create Department</button>
        </div>
    </form>
</div>
@endsection
