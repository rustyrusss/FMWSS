@extends('layouts.app')

@section('title', 'Add Section')
@section('subtitle', 'Create a new class section')

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('sections.store') }}">
        @csrf

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Section Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., 1A, 2B" class="form-input">
                        @error('name')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Program *</label>
                        <input type="text" name="program" value="{{ old('program') }}" required placeholder="e.g., BSIT, BSCS" class="form-input">
                        @error('program')
                            <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Year Level *</label>
                        <select name="year_level" required class="form-input">
                            <option value="">Select Year Level</option>
                            <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                            <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Max Students *</label>
                        <input type="number" name="max_students" value="{{ old('max_students', 40) }}" min="1" required class="form-input">
                    </div>
                </div>

                <div>
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-input">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('sections.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Create Section</button>
        </div>
    </form>
</div>
@endsection
