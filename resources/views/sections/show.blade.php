@extends('layouts.app')

@section('title', $section->name)
@section('subtitle', 'Section Details')

@section('content')
@php
    $yearColors = [
        '1st Year' => '#3b82f6',
        '2nd Year' => '#10b981', 
        '3rd Year' => '#f59e0b',
        '4th Year' => '#ef4444',
    ];
    $color = $yearColors[$section->year_level] ?? '#6b7280';
@endphp

<div style="max-width: 1000px;">
    <!-- Section Header Card -->
    <div class="card" style="margin-bottom: 24px; overflow: hidden;">
        <div style="height: 8px; background: {{ $color }};"></div>
        <div style="padding: 32px;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="display: flex; gap: 20px; align-items: start;">
                    <div style="width: 72px; height: 72px; background: {{ $color }}20; border-radius: 16px; display: flex; align-items: center; justify-content: center; border: 3px solid {{ $color }}40;">
                        <span style="font-size: 20px; font-weight: 700; color: {{ $color }};">{{ $section->name }}</span>
                    </div>
                    <div>
                        <h2 style="font-size: 28px; font-weight: 700; color: #0f172a; margin: 0;">{{ $section->program }} - {{ $section->name }}</h2>
                        <p style="font-size: 18px; color: #64748b; margin: 8px 0 0 0;">{{ $section->year_level }}</p>
                        <div style="display: flex; gap: 12px; margin-top: 16px;">
                            <span class="badge {{ $section->is_active ? 'badge-success' : 'badge-gray' }}" style="font-size: 13px; padding: 6px 14px;">
                                {{ $section->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('sections.edit', $section) }}" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Section
                </a>
            </div>
        </div>
    </div>

    <!-- Section Info Grid -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 24px;">
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 32px;">
                <div style="width: 56px; height: 56px; background: #dbeafe; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="28" height="28" fill="none" stroke="#2563eb" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Department</p>
                <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $section->department?->name ?? 'Not Assigned' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body" style="text-align: center; padding: 32px;">
                <div style="width: 56px; height: 56px; background: #d1fae5; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="28" height="28" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Max Students</p>
                <p style="font-size: 28px; font-weight: 700; color: #0f172a; margin: 0;">{{ $section->max_students }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body" style="text-align: center; padding: 32px;">
                <div style="width: 56px; height: 56px; background: #fef3c7; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="28" height="28" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Assigned Subjects</p>
                @php
                    $assignmentCount = $section->teachingAssignments()
                        ->whereHas('semester', fn($q) => $q->where('is_current', true))
                        ->count();
                @endphp
                <p style="font-size: 28px; font-weight: 700; color: #0f172a; margin: 0;">{{ $assignmentCount }}</p>
            </div>
        </div>
    </div>

    <!-- Current Subjects -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Current Subjects & Schedule</h3>
            <span style="font-size: 14px; color: #64748b;">This Semester</span>
        </div>
        @php
            $assignments = $section->teachingAssignments()
                ->with(['subject', 'user', 'schedules', 'room'])
                ->whereHas('semester', function($q) {
                    $q->where('is_current', true);
                })->get();
        @endphp
        @if($assignments->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Faculty</th>
                            <th>Schedule</th>
                            <th>Room</th>
                            <th style="text-align: center;">Hours</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 6px; height: 40px; border-radius: 3px; background: {{ $assignment->subject->color ?? '#3b82f6' }};"></div>
                                        <div>
                                            <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $assignment->subject->code }}</p>
                                            <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $assignment->subject->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #f59e0b; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 600;">
                                            {{ strtoupper(substr($assignment->user->name, 0, 2)) }}
                                        </div>
                                        <span style="font-weight: 500; color: #374151;">{{ $assignment->user->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    @forelse($assignment->schedules as $schedule)
                                        <div style="font-size: 12px; color: #374151; margin-bottom: 2px;">
                                            <span style="font-weight: 500; text-transform: capitalize;">{{ $schedule->day_of_week }}</span>
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                        </div>
                                    @empty
                                        <span style="font-size: 12px; color: #94a3b8;">No schedule</span>
                                    @endforelse
                                </td>
                                <td>{{ $assignment->room->name ?? '-' }}</td>
                                <td style="text-align: center;">
                                    <span style="font-size: 16px; font-weight: 700; color: #0f172a;">{{ $assignment->hours_per_week }}h</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Total Hours -->
            <div style="padding: 16px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 32px;">
                <div>
                    <span style="font-size: 13px; color: #64748b;">Total Subjects:</span>
                    <span style="font-size: 16px; font-weight: 700; color: #0f172a; margin-left: 8px;">{{ $assignments->count() }}</span>
                </div>
                <div>
                    <span style="font-size: 13px; color: #64748b;">Total Hours/Week:</span>
                    <span style="font-size: 16px; font-weight: 700; color: #0f172a; margin-left: 8px;">{{ $assignments->sum('hours_per_week') }}h</span>
                </div>
            </div>
        @else
            <div style="padding: 48px; text-align: center;">
                <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="32" height="32" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <p style="font-size: 16px; font-weight: 500; color: #374151; margin: 0;">No subjects assigned yet</p>
                <p style="font-size: 14px; color: #64748b; margin: 8px 0 0 0;">This section has no teaching assignments for the current semester.</p>
                <a href="{{ route('assignments.create') }}" class="btn btn-primary" style="margin-top: 16px;">Create Assignment</a>
            </div>
        @endif
    </div>

    <!-- Back Link -->
    <div style="margin-top: 24px;">
        <a href="{{ route('sections.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-size: 14px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Sections
        </a>
    </div>
</div>
@endsection