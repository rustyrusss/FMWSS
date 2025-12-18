@extends('layouts.app')

@section('title', 'Edit Faculty Member')
@section('subtitle', $faculty->name)

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('faculty.update', $faculty) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Account Information -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $faculty->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $faculty->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('password') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Leave blank to keep current password</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                </div>
            </div>
        </div>

        <!-- Faculty Profile -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Faculty Profile</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID *</label>
                    <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $faculty->facultyProfile?->employee_id) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('employee_id') border-red-500 @enderror">
                    @error('employee_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select name="department_id" id="department_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $faculty->facultyProfile?->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Position *</label>
                    <input type="text" name="position" id="position" value="{{ old('position', $faculty->facultyProfile?->position) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('position') border-red-500 @enderror">
                    @error('position')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="employment_type" class="block text-sm font-medium text-gray-700 mb-1">Employment Type *</label>
                    <select name="employment_type" id="employment_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        <option value="full-time" {{ old('employment_type', $faculty->facultyProfile?->employment_type) == 'full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="part-time" {{ old('employment_type', $faculty->facultyProfile?->employment_type) == 'part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="contractual" {{ old('employment_type', $faculty->facultyProfile?->employment_type) == 'contractual' ? 'selected' : '' }}>Contractual</option>
                    </select>
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $faculty->facultyProfile?->phone) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                </div>

                <div>
                    <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-1">Hire Date</label>
                    <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $faculty->facultyProfile?->hire_date?->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                </div>

                <div class="md:col-span-2">
                    <label for="specializations" class="block text-sm font-medium text-gray-700 mb-1">Specializations</label>
                    <input type="text" name="specializations" id="specializations" value="{{ old('specializations', is_array($faculty->facultyProfile?->specializations) ? implode(', ', $faculty->facultyProfile->specializations) : '') }}" placeholder="Comma-separated (e.g., Web Development, Database, AI)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500">Enter specializations separated by commas</p>
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faculty->facultyProfile?->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-amber-500 focus:ring-amber-500">
                        <span class="text-sm text-gray-700">Active faculty member</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <form method="POST" action="{{ route('faculty.destroy', $faculty) }}" onsubmit="return confirm('Are you sure you want to delete this faculty member?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete Faculty Member</button>
            </form>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('faculty.show', $faculty) }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </div>
    </form>
</div>
@endsection
