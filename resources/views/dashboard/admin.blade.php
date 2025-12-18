@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back! Here\'s an overview of faculty workload.')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = in_array($user->role, ['admin', 'dean']);
@endphp

@if($isAdmin)
    {{-- Admin Dashboard --}}
    @php
        // Fetch stats directly
        $totalFaculty = \App\Models\User::whereHas('facultyProfile')->count();
        $totalSubjects = \App\Models\Subject::where('is_active', true)->count();
        $totalDepartments = \App\Models\Department::count();
        $pendingRequests = \App\Models\WorkloadAdjustment::where('status', 'pending')->count();
        
        // Calculate workload distribution
        $facultyMembers = \App\Models\User::whereHas('facultyProfile')
            ->with('facultyProfile.department')
            ->get();
        
        $optimalCount = 0;
        $underloadCount = 0;
        $overloadCount = 0;
        
        foreach ($facultyMembers as $member) {
            $dept = $member->facultyProfile?->department;
            $minH = $dept?->min_hours_per_faculty ?? 12;
            $maxH = $dept?->max_hours_per_faculty ?? 21;
            
            $load = $member->teachingAssignments()
                ->whereHas('semester', fn($q) => $q->where('is_current', true))
                ->sum('hours_per_week');
            
            if ($load < $minH) $underloadCount++;
            elseif ($load > $maxH) $overloadCount++;
            else $optimalCount++;
        }
        
        // Recent requests
        $recentRequests = \App\Models\WorkloadAdjustment::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        // All departments
        $allDepartments = \App\Models\Department::withCount(['facultyProfiles', 'subjects'])->get();
    @endphp

    <!-- Stats Grid -->
    <div style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
        <a href="{{ route('reports.faculty-summary.pdf') }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Export All Faculty Report (PDF)
        </a>
    </div>
    <div class="stats-grid">
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <div class="stat-label">Total Faculty</div>
                    <div class="stat-value">{{ $totalFaculty }}</div>
                </div>
                <div style="width: 52px; height: 52px; background: #dbeafe; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #2563eb;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <div class="stat-label">Active Subjects</div>
                    <div class="stat-value">{{ $totalSubjects }}</div>
                </div>
                <div style="width: 52px; height: 52px; background: #d1fae5; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #059669;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <div class="stat-label">Departments</div>
                    <div class="stat-value">{{ $totalDepartments }}</div>
                </div>
                <div style="width: 52px; height: 52px; background: #ede9fe; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #7c3aed;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <div class="stat-label">Pending Requests</div>
                    <div class="stat-value">{{ $pendingRequests }}</div>
                </div>
                <div style="width: 52px; height: 52px; background: #fef3c7; border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #d97706;">
                    <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Workload Distribution -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Workload Distribution</h3>
            </div>
            <div class="card-body">
                @php $total = max($totalFaculty, 1); @endphp

                <div style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 14px; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <span style="width: 12px; height: 12px; background: #10b981; border-radius: 3px;"></span>
                            Optimal Load
                        </span>
                        <span style="font-size: 14px; font-weight: 600; color: #059669;">{{ $optimalCount }} faculty</span>
                    </div>
                    <div style="height: 12px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                        <div style="width: {{ ($optimalCount / $total) * 100 }}%; height: 100%; background: #10b981; border-radius: 999px;"></div>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 14px; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <span style="width: 12px; height: 12px; background: #3b82f6; border-radius: 3px;"></span>
                            Underload
                        </span>
                        <span style="font-size: 14px; font-weight: 600; color: #2563eb;">{{ $underloadCount }} faculty</span>
                    </div>
                    <div style="height: 12px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                        <div style="width: {{ ($underloadCount / $total) * 100 }}%; height: 100%; background: #3b82f6; border-radius: 999px;"></div>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 14px; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <span style="width: 12px; height: 12px; background: #ef4444; border-radius: 3px;"></span>
                            Overload
                        </span>
                        <span style="font-size: 14px; font-weight: 600; color: #dc2626;">{{ $overloadCount }} faculty</span>
                    </div>
                    <div style="height: 12px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                        <div style="width: {{ ($overloadCount / $total) * 100 }}%; height: 100%; background: #ef4444; border-radius: 999px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Requests -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Requests</h3>
                <a href="{{ route('adjustments.index') }}" style="color: #f59e0b; font-size: 14px; font-weight: 500;">View all →</a>
            </div>
            <div style="max-height: 280px; overflow-y: auto;">
                @forelse($recentRequests as $request)
                    <a href="{{ route('adjustments.show', $request) }}" style="display: flex; align-items: center; gap: 16px; padding: 16px 24px; border-bottom: 1px solid #f1f5f9; color: inherit;">
                        <div style="width: 42px; height: 42px; border-radius: 50%; background: #f59e0b; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: 600;">
                            {{ strtoupper(substr($request->user->name, 0, 2)) }}
                        </div>
                        <div style="flex: 1;">
                            <p style="font-size: 14px; font-weight: 500; color: #0f172a; margin: 0;">{{ $request->user->name }}</p>
                            <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $request->getTypeLabel() }}</p>
                        </div>
                        <span class="badge badge-{{ $request->status === 'pending' ? 'warning' : ($request->status === 'approved' ? 'success' : 'danger') }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </a>
                @empty
                    <div style="padding: 40px; text-align: center; color: #64748b;">No recent requests</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Departments Table -->
    <div class="card" style="margin-top: 24px;">
        <div class="card-header">
            <h3 class="card-title">Department Overview</h3>
            <a href="{{ route('departments.index') }}" style="color: #f59e0b; font-size: 14px; font-weight: 500;">Manage →</a>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th style="text-align: center;">Faculty</th>
                        <th style="text-align: center;">Optimal</th>
                        <th style="text-align: center;">Underload</th>
                        <th style="text-align: center;">Overload</th>
                        <th>Workload Range</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allDepartments as $dept)
                        @php
                            $deptOptimal = 0;
                            $deptUnderload = 0;
                            $deptOverload = 0;
                            
                            foreach($dept->facultyProfiles as $profile) {
                                $hours = $profile->user->teachingAssignments()
                                    ->whereHas('semester', fn($q) => $q->where('is_current', true))
                                    ->sum('hours_per_week');
                                
                                if ($hours < $dept->min_hours_per_faculty) $deptUnderload++;
                                elseif ($hours > $dept->max_hours_per_faculty) $deptOverload++;
                                else $deptOptimal++;
                            }
                            
                            $colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
                            $color = $colors[$loop->index % count($colors)];
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: {{ $color }}15; display: flex; align-items: center; justify-content: center; font-weight: 700; color: {{ $color }}; font-size: 11px; border: 2px solid {{ $color }}30;">
                                        {{ $dept->code }}
                                    </div>
                                    <span style="font-weight: 500; color: #0f172a;">{{ $dept->name }}</span>
                                </div>
                            </td>
                            <td style="text-align: center; font-weight: 700; font-size: 18px; color: #0f172a;">{{ $dept->faculty_profiles_count }}</td>
                            <td style="text-align: center;"><span class="badge badge-success">{{ $deptOptimal }}</span></td>
                            <td style="text-align: center;"><span class="badge badge-info">{{ $deptUnderload }}</span></td>
                            <td style="text-align: center;"><span class="badge badge-danger">{{ $deptOverload }}</span></td>
                            <td style="color: #64748b;">{{ $dept->min_hours_per_faculty }} - {{ $dept->max_hours_per_faculty }} hrs/week</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                                No departments found. <a href="{{ route('departments.create') }}" style="color: #f59e0b;">Add one now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@else
    {{-- Faculty Dashboard --}}
    @php
        $profile = $user->facultyProfile;
        $department = $profile?->department;
        
        $currentSemester = \App\Models\Semester::where('is_current', true)->first();
        
        $assignments = $user->teachingAssignments()
            ->with(['subject', 'section', 'room', 'schedules'])
            ->whereHas('semester', fn($q) => $q->where('is_current', true))
            ->get();
        
        $currentLoad = $assignments->sum('hours_per_week');
        $lectureHours = $assignments->sum(fn($a) => $a->subject->lecture_hours ?? 0);
        $labHours = $assignments->sum(fn($a) => $a->subject->lab_hours ?? 0);
        
        $minHours = $department?->min_hours_per_faculty ?? 12;
        $maxHours = $department?->max_hours_per_faculty ?? 21;
        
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
        
        $percentage = min(($currentLoad / max($maxHours, 1)) * 100, 100);
        
        $recentRequests = $user->workloadAdjustments()->with('semester')->latest()->take(5)->get();
        $pendingRequests = $user->workloadAdjustments()->where('status', 'pending')->count();
    @endphp

    <!-- Workload Overview Card -->
    <div class="card" style="margin-bottom: 24px; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #1e293b, #334155); padding: 32px;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <h2 style="color: white; font-size: 24px; font-weight: 700; margin: 0 0 8px 0;">Current Workload</h2>
                    <p style="color: #94a3b8; font-size: 14px; margin: 0;">
                        {{ $currentSemester?->name ?? 'Current Semester' }} 
                        @if($currentSemester?->academicYear)
                            - {{ $currentSemester->academicYear->name }}
                        @endif
                    </p>
                </div>
                <span class="badge {{ $statusBadge }}" style="font-size: 14px; padding: 10px 20px;">{{ $status }}</span>
            </div>
            
            <div style="display: flex; align-items: end; gap: 40px; margin-top: 24px;">
                <div>
                    <div style="font-size: 64px; font-weight: 700; color: white; line-height: 1;">{{ $currentLoad }}</div>
                    <div style="font-size: 16px; color: #94a3b8;">hours per week</div>
                </div>
                <div style="flex: 1; max-width: 400px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; color: #94a3b8;">
                        <span>Progress</span>
                        <span>{{ $currentLoad }} / {{ $maxHours }} hours</span>
                    </div>
                    <div style="height: 12px; background: rgba(255,255,255,0.2); border-radius: 999px; overflow: hidden;">
                        <div style="width: {{ $percentage }}%; height: 100%; background: {{ $statusColor }}; border-radius: 999px;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 8px; font-size: 11px; color: #64748b;">
                        <span>Min: {{ $minHours }}h</span>
                        <span>Max: {{ $maxHours }}h</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); border-top: 1px solid #e2e8f0;">
            <div style="padding: 24px; text-align: center; border-right: 1px solid #e2e8f0;">
                <div style="font-size: 32px; font-weight: 700; color: #0f172a;">{{ $assignments->count() }}</div>
                <div style="font-size: 13px; color: #64748b;">Subjects</div>
            </div>
            <div style="padding: 24px; text-align: center; border-right: 1px solid #e2e8f0;">
                <div style="font-size: 32px; font-weight: 700; color: #0f172a;">{{ $assignments->pluck('section_id')->unique()->count() }}</div>
                <div style="font-size: 13px; color: #64748b;">Sections</div>
            </div>
            <div style="padding: 24px; text-align: center; border-right: 1px solid #e2e8f0;">
                <div style="font-size: 32px; font-weight: 700; color: #0f172a;">{{ $lectureHours }}</div>
                <div style="font-size: 13px; color: #64748b;">Lecture Hours</div>
            </div>
            <div style="padding: 24px; text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #0f172a;">{{ $labHours }}</div>
                <div style="font-size: 13px; color: #64748b;">Lab Hours</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Current Assignments -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Current Teaching Assignments</h3>
            </div>
            @if($assignments->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Section</th>
                                <th>Schedule</th>
                                <th style="text-align: center;">Hours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $assignment)
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div style="width: 6px; height: 36px; border-radius: 3px; background: {{ $assignment->subject->color ?? '#3b82f6' }};"></div>
                                            <div>
                                                <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $assignment->subject->code }}</p>
                                                <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $assignment->subject->name }}</p>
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
                                            <span style="font-size: 12px; color: #94a3b8;">No schedule set</span>
                                        @endforelse
                                    </td>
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
                        <svg width="32" height="32" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <p style="font-size: 16px; font-weight: 500; color: #374151; margin: 0;">No assignments yet</p>
                    <p style="font-size: 14px; color: #64748b; margin: 8px 0 0 0;">You don't have any teaching assignments for this semester.</p>
                </div>
            @endif
        </div>

        <!-- Right Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('reports.faculty.pdf', $user) }}" class="btn btn-primary" style="width: 100%; margin-bottom: 12px;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Export My Workload PDF
                    </a>
                    <a href="{{ route('adjustments.create') }}" class="btn btn-secondary" style="width: 100%; margin-bottom: 12px;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Request Adjustment
                    </a>
                    <a href="{{ route('adjustments.index') }}" class="btn btn-secondary" style="width: 100%;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        View My Requests
                        @if($pendingRequests > 0)
                            <span style="margin-left: auto; background: #fef3c7; color: #92400e; font-size: 11px; padding: 2px 8px; border-radius: 999px;">{{ $pendingRequests }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Recent Requests -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">My Recent Requests</h3>
                </div>
                @if($recentRequests->count() > 0)
                    <div style="max-height: 300px; overflow-y: auto;">
                        @foreach($recentRequests as $request)
                            <a href="{{ route('adjustments.show', $request) }}" style="display: block; padding: 16px 24px; border-bottom: 1px solid #f1f5f9; color: inherit;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 6px;">
                                    <span style="font-weight: 500; color: #0f172a;">{{ $request->getTypeLabel() }}</span>
                                    <span class="badge badge-{{ $request->status === 'pending' ? 'warning' : ($request->status === 'approved' ? 'success' : 'danger') }}">{{ ucfirst($request->status) }}</span>
                                </div>
                                <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $request->created_at->diffForHumans() }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div style="padding: 32px; text-align: center; color: #64748b;">
                        <p style="margin: 0;">No adjustment requests yet</p>
                    </div>
                @endif
            </div>

            <!-- Faculty Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">My Information</h3>
                </div>
                <div class="card-body">
                    <div style="display: grid; gap: 16px;">
                        <div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Department</p>
                            <p style="font-weight: 500; color: #0f172a; margin: 0;">{{ $department?->name ?? 'Not Assigned' }}</p>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Position</p>
                            <p style="font-weight: 500; color: #0f172a; margin: 0;">{{ $profile?->position ?? '-' }}</p>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Employment Type</p>
                            <p style="font-weight: 500; color: #0f172a; margin: 0; text-transform: capitalize;">{{ $profile?->employment_type ?? '-' }}</p>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 4px 0;">Workload Range</p>
                            <p style="font-weight: 500; color: #0f172a; margin: 0;">{{ $minHours }} - {{ $maxHours }} hours/week</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection