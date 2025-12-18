@extends('layouts.app')

@section('title', 'Create Academic Year')
@section('subtitle', 'Add a new academic year')

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('academic-years.store') }}">
        @csrf

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label class="form-label">Academic Year Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., 2024-2025" class="form-input">
                    @error('name')
                        <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required class="form-input">
                        @error('start_date')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">End Date *</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" required class="form-input">
                        @error('end_date')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_current" value="1" {{ old('is_current') ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span style="font-size: 14px; color: #374151;">Set as current academic year</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('academic-years.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Create Academic Year</button>
        </div>
    </form>
</div>
@endsection
