@extends('layouts.app')

@section('title', $faculty->name)
@section('subtitle', 'Faculty Member Profile')

@section('content')
@php
    $profile = $faculty->facultyProfile;
    $department = $profile?->department;
    
    // Calculate current workload
    $currentLoad = $faculty->teachingAssignments()
        ->whereHas('semester', function($q) {
            $q->where('is_current', true);
        })->sum('hours_per_week');
    
    $minHours = $department?->min_hours_per_faculty ?? 12;
    $maxHours = $department?->max_hours_per_faculty ?? 21;
    
    // Determine status
    if ($currentLoad < $minHours) {
        $status = 'Underload';
        $statusBadge = 'badge-info';
        $statusColor = '#3b82f6';
    } elseif ($currentLoad > $maxHours) {
        $status = 'Overload';
        $statusBadge = 'badge-danger';
        $statusColor = '#ef4444';
    } else {
        $status = 'Optimal';
        $statusBadge = 'badge-success';
        $statusColor = '#10b981';
    }
    
    // Get current semester assignments
    $currentAssignments = $faculty->teachingAssignments()
        ->with(['subject', 'section', 'schedules'])
        ->whereHas('semester', function($q) {
            $q->where('is_current', true);
        })->get();
    
    // Handle specializations - could be array, JSON string, or comma-separated string
    $specializations = [];
    if ($profile?->specializations) {
        if (is_array($profile->specializations)) {
            $specializations = $profile->specializations;
        } elseif (is_string($profile->specializations)) {
            // Try JSON decode first
            $decoded = json_decode($profile->specializations, true);
            if (is_array($decoded)) {
                $specializations = $decoded;
            } else {
                // Treat as comma-separated
                $specializations = array_map('trim', explode(',', $profile->specializations));
            }
        }
    }
@endphp

<div style="max-width: 1000px;">
    <!-- Profile Header Card -->
    <div class="card" style="margin-bottom: 24px;">
        <div style="background: linear-gradient(135deg, #1e293b, #334155); padding: 32px; display: flex; align-items: center; gap: 24px;">
            <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: 700; border: 4px solid rgba(255,255,255,0.2);">
                {{ strtoupper(substr($faculty->name, 0, 2)) }}
            </div>
            <div style="flex: 1;">
                <h2 style="color: white; font-size: 28px; font-weight: 700; margin: 0;">{{ $faculty->name }}</h2>
                <p style="color: #94a3b8; font-size: 16px; margin: 8px 0 0 0;">{{ $faculty->email }}</p>
                <div style="display: flex; gap: 12px; margin-top: 16px;">
                    <span class="badge {{ $statusBadge }}" style="font-size: 14px; padding: 8px 16px;">{{ $status }}</span>
                    @if($profile?->employment_type)
                        <span class="badge badge-gray" style="font-size: 14px; padding: 8px 16px; text-transform: capitalize;">{{ $profile->employment_type }}</span>
                    @endif
                </div>
            </div>
            <div style="display: flex; gap: 12px;">
                <a href="{{ route('faculty.edit', $faculty) }}" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit
                </a>
                <a href="{{ route('reports.faculty.pdf', $faculty) }}" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export PDF
                </a>
            </div>
        </div>

        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;">
                <div>
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 4px 0;">Employee ID</p>
                    <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $profile?->employee_id ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 4px 0;">Department</p>
                    <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $department?->name ?? 'Not Assigned' }}</p>
                </div>
                <div>
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 4px 0;">Position</p>
                    <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $profile?->position ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 4px 0;">Years of Service</p>
                    <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $profile?->years_of_service ?? 0 }} years</p>
                </div>
            </div>

            @if(count($specializations) > 0)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #f1f5f9;">
                    <p style="font-size: 13px; color: #64748b; margin: 0 0 12px 0;">Specializations</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($specializations as $spec)
                            @if(!empty(trim($spec)))
                                <span style="padding: 6px 14px; background: #fef3c7; color: #92400e; font-size: 13px; font-weight: 500; border-radius: 20px;">{{ trim($spec) }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Workload Overview -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h3 class="card-title">Workload Overview</h3>
            <span style="font-size: 14px; color: #64748b;">Current Semester</span>
        </div>
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 40px;">
                <div style="text-align: center;">
                    <div style="font-size: 56px; font-weight: 700; color: {{ $statusColor }};">{{ $currentLoad }}</div>
                    <div style="font-size: 14px; color: #64748b;">Teaching Hours</div>
                </div>
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 14px; color: #64748b;">Workload Status</span>
                        <span style="font-size: 14px; font-weight: 600; color: {{ $statusColor }};">{{ $status }}</span>
                    </div>
                    <div style="height: 16px; background: #e2e8f0; border-radius: 999px; overflow: hidden; position: relative;">
                        <div style="position: absolute; left: {{ ($minHours / $maxHours) * 100 }}%; top: 0; bottom: 0; width: 2px; background: #94a3b8;"></div>
                        <div style="width: {{ min(($currentLoad / $maxHours) * 100, 100) }}%; height: 100%; background: {{ $statusColor }}; border-radius: 999px;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 8px; font-size: 12px; color: #94a3b8;">
                        <span>0h</span>
                        <span>Min: {{ $minHours }}h</span>
                        <span>Max: {{ $maxHours }}h</span>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; text-align: center;">
                    <div style="padding: 16px 24px; background: #f8fafc; border-radius: 12px;">
                        <div style="font-size: 28px; font-weight: 700; color: #0f172a;">{{ $currentAssignments->count() }}</div>
                        <div style="font-size: 12px; color: #64748b;">Subjects</div>
                    </div>
                    <div style="padding: 16px 24px; background: #f8fafc; border-radius: 12px;">
                        <div style="font-size: 28px; font-weight: 700; color: #0f172a;">{{ $currentAssignments->pluck('section_id')->unique()->count() }}</div>
                        <div style="font-size: 12px; color: #64748b;">Sections</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Assignments -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Current Teaching Assignments</h3>
        </div>
        @if($currentAssignments->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Section</th>
                            <th>Schedule</th>
                            <th style="text-align: center;">Hours/Week</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($currentAssignments as $assignment)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 8px; height: 40px; border-radius: 4px; background: {{ $assignment->subject->color ?? '#3b82f6' }};"></div>
                                        <div>
                                            <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $assignment->subject->code }}</p>
                                            <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $assignment->subject->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 500; color: #0f172a;">{{ $assignment->section->program ?? '' }} {{ $assignment->section->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @foreach($assignment->schedules as $schedule)
                                        <div style="font-size: 13px; color: #374151; margin-bottom: 2px;">
                                            <span style="font-weight: 500; text-transform: capitalize;">{{ $schedule->day_of_week }}</span>
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                        </div>
                                    @endforeach
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-size: 18px; font-weight: 700; color: #0f172a;">{{ $assignment->hours_per_week }}h</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="padding: 48px; text-align: center; color: #64748b;">
                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 16px; opacity: 0.5;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p style="font-size: 16px; font-weight: 500; margin: 0;">No assignments for current semester</p>
                <p style="font-size: 14px; margin: 8px 0 0 0;">This faculty member has no teaching assignments yet.</p>
            </div>
        @endif
    </div>

    <!-- Back Link -->
    <div style="margin-top: 24px;">
        <a href="{{ route('faculty.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-size: 14px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Faculty List
        </a>
    </div>
</div>
@endsection