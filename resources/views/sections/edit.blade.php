@extends('layouts.app')

@section('title', 'Edit Section')
@section('subtitle', $section->program . ' - ' . $section->name)

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('sections.update', $section) }}">
        @csrf
        @method('PUT')

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Section Name *</label>
                        <input type="text" name="name" value="{{ old('name', $section->name) }}" required class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Program *</label>
                        <input type="text" name="program" value="{{ old('program', $section->program) }}" required class="form-input">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Year Level *</label>
                        <select name="year_level" required class="form-input">
                            <option value="1st Year" {{ old('year_level', $section->year_level) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                            <option value="2nd Year" {{ old('year_level', $section->year_level) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3rd Year" {{ old('year_level', $section->year_level) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4th Year" {{ old('year_level', $section->year_level) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Max Students *</label>
                        <input type="number" name="max_students" value="{{ old('max_students', $section->max_students) }}" min="1" required class="form-input">
                    </div>
                </div>

                <div>
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-input">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $section->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span style="font-size: 14px; color: #374151;">Section is active</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('sections.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Update Section</button>
        </div>
    </form>
</div>
@endsection
