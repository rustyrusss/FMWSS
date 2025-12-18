@extends('layouts.app')

@section('title', 'Add New Subject')
@section('subtitle', 'Create a new subject or course')

@section('content')
<div style="max-width: 700px;">
    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Subject Information</h3>
            </div>
            <div class="card-body">
                <!-- Code and Name -->
                <div style="display: grid; grid-template-columns: 150px 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Subject Code *</label>
                        <input type="text" name="code" value="{{ old('code') }}" required class="form-input" placeholder="CC101" style="text-transform: uppercase;">
                        @error('code')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Subject Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Introduction to Computing">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-textarea" placeholder="Brief description of the subject...">{{ old('description') }}</textarea>
                </div>

                <!-- Department and Type -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Department *</label>
                        <select name="department_id" required class="form-select">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Subject Type *</label>
                        <select name="type" required class="form-select" id="subjectType" onchange="updateHoursFields()">
                            <option value="lecture" {{ old('type') == 'lecture' ? 'selected' : '' }}>Lecture Only</option>
                            <option value="laboratory" {{ old('type') == 'laboratory' ? 'selected' : '' }}>Laboratory Only</option>
                            <option value="lecture-lab" {{ old('type', 'lecture-lab') == 'lecture-lab' ? 'selected' : '' }}>Lecture + Laboratory</option>
                        </select>
                    </div>
                </div>

                <!-- Hours and Units -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin: 0;" id="lectureHoursGroup">
                        <label class="form-label">Lecture Hours/Week *</label>
                        <input type="number" name="lecture_hours" value="{{ old('lecture_hours', 3) }}" min="0" required class="form-input" id="lectureHours">
                    </div>

                    <div class="form-group" style="margin: 0;" id="labHoursGroup">
                        <label class="form-label">Lab Hours/Week *</label>
                        <input type="number" name="lab_hours" value="{{ old('lab_hours', 0) }}" min="0" required class="form-input" id="labHours">
                    </div>

                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Units *</label>
                        <input type="number" name="units" value="{{ old('units', 3) }}" min="1" max="6" required class="form-input">
                    </div>
                </div>

                <!-- Color Picker -->
                <div class="form-group">
                    <label class="form-label">Subject Color</label>
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <input type="color" name="color" value="{{ old('color', '#3b82f6') }}" id="colorPicker" style="width: 60px; height: 40px; border: none; border-radius: 8px; cursor: pointer;">
                        <div style="display: flex; gap: 8px;">
                            @foreach(['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899', '#6366f1'] as $color)
                                <button type="button" onclick="document.getElementById('colorPicker').value='{{ $color }}'" style="width: 32px; height: 32px; background: {{ $color }}; border: none; border-radius: 6px; cursor: pointer;"></button>
                            @endforeach
                        </div>
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-top: 8px;">This color will be used to identify the subject in schedules and charts.</p>
                </div>

                <!-- Active Status -->
                <div style="padding: 16px; background: #f8fafc; border-radius: 10px;">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                        <div>
                            <span style="font-size: 14px; font-weight: 500; color: #1e293b;">Active Subject</span>
                            <p style="font-size: 12px; color: #64748b; margin: 0;">Active subjects can be assigned to faculty members.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Create Subject
            </button>
        </div>
    </form>
</div>

<script>
function updateHoursFields() {
    const type = document.getElementById('subjectType').value;
    const lectureGroup = document.getElementById('lectureHoursGroup');
    const labGroup = document.getElementById('labHoursGroup');
    const lectureInput = document.getElementById('lectureHours');
    const labInput = document.getElementById('labHours');
    
    if (type === 'lecture') {
        lectureGroup.style.opacity = '1';
        labGroup.style.opacity = '0.5';
        labInput.value = 0;
    } else if (type === 'laboratory') {
        lectureGroup.style.opacity = '0.5';
        labGroup.style.opacity = '1';
        lectureInput.value = 0;
    } else {
        lectureGroup.style.opacity = '1';
        labGroup.style.opacity = '1';
    }
}

// Run on page load
updateHoursFields();
</script>
@endsection