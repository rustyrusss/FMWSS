@extends('layouts.app')

@section('title', 'Edit Department')
@section('subtitle', $department->name)

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('departments.update', $department) }}">
        @csrf
        @method('PUT')

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Department Name *</label>
                        <input type="text" name="name" value="{{ old('name', $department->name) }}" required class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Code *</label>
                        <input type="text" name="code" value="{{ old('code', $department->code) }}" required class="form-input">
                    </div>
                </div>

                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-input">{{ old('description', $department->description) }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Min Hours per Faculty *</label>
                        <input type="number" name="min_hours_per_faculty" value="{{ old('min_hours_per_faculty', $department->min_hours_per_faculty) }}" min="1" required class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Max Hours per Faculty *</label>
                        <input type="number" name="max_hours_per_faculty" value="{{ old('max_hours_per_faculty', $department->max_hours_per_faculty) }}" min="1" required class="form-input">
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('departments.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Update Department</button>
        </div>
    </form>
</div>
@endsection
