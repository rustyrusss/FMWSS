@extends('layouts.app')

@section('title', 'Edit Semester')
@section('subtitle', $semester->name)

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('semesters.update', $semester) }}">
        @csrf
        @method('PUT')

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label class="form-label">Academic Year *</label>
                    <select name="academic_year_id" required class="form-input">
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ old('academic_year_id', $semester->academic_year_id) == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Semester Name *</label>
                    <input type="text" name="name" value="{{ old('name', $semester->name) }}" required class="form-input">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $semester->start_date->format('Y-m-d')) }}" required class="form-input">
                    </div>

                    <div>
                        <label class="form-label">End Date *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $semester->end_date->format('Y-m-d')) }}" required class="form-input">
                    </div>
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_current" value="1" {{ old('is_current', $semester->is_current) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span style="font-size: 14px; color: #374151;">Set as current semester</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('semesters.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Update Semester</button>
        </div>
    </form>
</div>
@endsection
