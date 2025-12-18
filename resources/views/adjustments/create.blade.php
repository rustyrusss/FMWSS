@extends('layouts.app')

@section('title', 'Request Workload Adjustment')
@section('subtitle', 'Submit a new workload adjustment request')

@section('content')
<div class="max-w-2xl">
    <!-- Current Workload Summary -->
    <div class="card p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Current Workload</h3>
        @if($currentSemester)
            <p class="text-sm text-gray-500 mb-4">{{ $currentSemester->name }} - {{ $currentSemester->academicYear->name }}</p>
            
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-3xl font-bold text-amber-500">{{ $currentWorkload['total_hours'] }}</p>
                    <p class="text-sm text-gray-500">Hours/Week</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-blue-500">{{ $currentWorkload['subjects_count'] }}</p>
                    <p class="text-sm text-gray-500">Subjects</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-green-500">{{ $currentWorkload['sections_count'] }}</p>
                    <p class="text-sm text-gray-500">Sections</p>
                </div>
            </div>

            <div class="mt-4 text-center">
                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $currentWorkload['status_class'] }}">
                    Status: {{ ucfirst($currentWorkload['status']) }}
                </span>
                <p class="text-xs text-gray-500 mt-2">Recommended: {{ $currentWorkload['min_hours'] }}-{{ $currentWorkload['max_hours'] }} hours</p>
            </div>
        @else
            <p class="text-gray-500 text-center">No current semester set.</p>
        @endif
    </div>

    <form method="POST" action="{{ route('adjustments.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Adjustment Request</h3>
            
            <div class="space-y-4">
                <div>
                    <label for="semester_id" class="block text-sm font-medium text-gray-700 mb-1">Semester *</label>
                    <select name="semester_id" id="semester_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ ($currentSemester?->id ?? old('semester_id')) == $sem->id ? 'selected' : '' }}>
                                {{ $sem->name }} - {{ $sem->academicYear->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Request Type *</label>
                    <select name="type" id="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        <option value="">Select Type</option>
                        <option value="increase" {{ old('type') == 'increase' ? 'selected' : '' }}>Request Load Increase</option>
                        <option value="decrease" {{ old('type') == 'decrease' ? 'selected' : '' }}>Request Load Decrease</option>
                        <option value="reassign" {{ old('type') == 'reassign' ? 'selected' : '' }}>Request Reassignment</option>
                        <option value="leave" {{ old('type') == 'leave' ? 'selected' : '' }}>Leave Request</option>
                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="requested_hours" class="block text-sm font-medium text-gray-700 mb-1">Requested Hours (optional)</label>
                    <input type="number" name="requested_hours" id="requested_hours" value="{{ old('requested_hours') }}" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500">If applicable, specify the number of hours you're requesting</p>
                </div>

                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Reason / Justification *</label>
                    <textarea name="reason" id="reason" rows="5" required placeholder="Please provide a detailed explanation for your request..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('adjustments.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Submit Request</button>
        </div>
    </form>
</div>
@endsection
