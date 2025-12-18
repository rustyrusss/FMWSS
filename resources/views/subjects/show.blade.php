@extends('layouts.app')

@section('title', $subject->code)
@section('subtitle', 'Subject Details')

@section('content')
<div style="max-width: 1000px;">
    <!-- Subject Header Card -->
    <div class="card" style="margin-bottom: 24px; overflow: hidden;">
        <div style="height: 8px; background: {{ $subject->color ?? '#3b82f6' }};"></div>
        <div style="padding: 32px;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="display: flex; gap: 20px; align-items: start;">
                    <div style="width: 72px; height: 72px; background: {{ $subject->color ?? '#3b82f6' }}20; border-radius: 16px; display: flex; align-items: center; justify-content: center; border: 3px solid {{ $subject->color ?? '#3b82f6' }}40;">
                        <span style="font-size: 24px; font-weight: 700; color: {{ $subject->color ?? '#3b82f6' }};">{{ substr($subject->code, 0, 2) }}</span>
                    </div>
                    <div>
                        <h2 style="font-size: 28px; font-weight: 700; color: #0f172a; margin: 0;">{{ $subject->code }}</h2>
                        <p style="font-size: 18px; color: #64748b; margin: 8px 0 0 0;">{{ $subject->name }}</p>
                        <div style="display: flex; gap: 12px; margin-top: 16px;">
                            <span class="badge {{ $subject->is_active ? 'badge-success' : 'badge-gray' }}" style="font-size: 13px; padding: 6px 14px;">
                                {{ $subject->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span class="badge badge-info" style="font-size: 13px; padding: 6px 14px; text-transform: capitalize;">
                                {{ str_replace('-', ' + ', $subject->type) }}
                            </span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit Subject
                </a>
            </div>
        </div>
    </div>

    <!-- Subject Info Grid -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 24px;">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Subject Information</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; gap: 20px;">
                    <div>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Department</p>
                        <p style="font-size: 16px; font-weight: 500; color: #0f172a; margin: 0;">{{ $subject->department?->name ?? 'Not Assigned' }}</p>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Subject Type</p>
                        <p style="font-size: 16px; font-weight: 500; color: #0f172a; margin: 0; text-transform: capitalize;">{{ str_replace('-', ' + ', $subject->type) }}</p>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Units</p>
                        <p style="font-size: 16px; font-weight: 500; color: #0f172a; margin: 0;">{{ $subject->units }} units</p>
                    </div>
                    @if($subject->description)
                        <div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Description</p>
                            <p style="font-size: 14px; color: #374151; margin: 0; line-height: 1.6;">{{ $subject->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Hours Distribution</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                    <div style="text-align: center; padding: 24px; background: #dbeafe; border-radius: 12px;">
                        <div style="font-size: 36px; font-weight: 700; color: #2563eb;">{{ $subject->lecture_hours }}</div>
                        <div style="font-size: 14px; color: #1e40af;">Lecture Hours</div>
                    </div>
                    <div style="text-align: center; padding: 24px; background: #d1fae5; border-radius: 12px;">
                        <div style="font-size: 36px; font-weight: 700; color: #059669;">{{ $subject->lab_hours }}</div>
                        <div style="font-size: 14px; color: #065f46;">Lab Hours</div>
                    </div>
                </div>
                <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border-radius: 12px; text-align: center;">
                    <div style="font-size: 14px; color: #64748b;">Total Hours per Week</div>
                    <div style="font-size: 28px; font-weight: 700; color: #0f172a;">{{ $subject->lecture_hours + $subject->lab_hours }} hours</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Assignments -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Current Teaching Assignments</h3>
            <span style="font-size: 14px; color: #64748b;">This Semester</span>
        </div>
        @php
            $assignments = $subject->teachingAssignments()
                ->with(['user', 'section', 'schedules', 'room'])
                ->whereHas('semester', function($q) {
                    $q->where('is_current', true);
                })->get();
        @endphp
        @if($assignments->count() > 0)
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Faculty</th>
                            <th>Section</th>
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
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #f59e0b; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: 600;">
                                            {{ strtoupper(substr($assignment->user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p style="font-weight: 500; color: #0f172a; margin: 0;">{{ $assignment->user->name }}</p>
                                            <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $assignment->user->facultyProfile?->position ?? 'Faculty' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 500; color: #374151;">{{ $assignment->section->name ?? 'N/A' }}</span>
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
        @else
            <div style="padding: 48px; text-align: center;">
                <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg width="32" height="32" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <p style="font-size: 16px; font-weight: 500; color: #374151; margin: 0;">No assignments yet</p>
                <p style="font-size: 14px; color: #64748b; margin: 8px 0 0 0;">This subject has no teaching assignments for the current semester.</p>
                <a href="{{ route('assignments.create') }}" class="btn btn-primary" style="margin-top: 16px;">Create Assignment</a>
            </div>
        @endif
    </div>

    <!-- Back Link -->
    <div style="margin-top: 24px;">
        <a href="{{ route('subjects.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-size: 14px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to Subjects
        </a>
    </div>
</div>
@endsection