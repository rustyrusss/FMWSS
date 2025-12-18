<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Faculty Workload Report - {{ $faculty->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1e293b;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #f59e0b;
        }
        .header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 12px;
            color: #64748b;
        }
        .logo-text {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .logo-text span {
            color: #f59e0b;
        }
        
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .profile-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .profile-header {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        .profile-name {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .profile-email {
            font-size: 12px;
            color: #64748b;
        }
        .profile-grid {
            display: table;
            width: 100%;
        }
        .profile-row {
            display: table-row;
        }
        .profile-item {
            display: table-cell;
            padding: 8px 15px 8px 0;
            width: 25%;
        }
        .profile-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .profile-value {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }
        
        .workload-box {
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .workload-header {
            text-align: center;
            margin-bottom: 15px;
        }
        .workload-hours {
            font-size: 48px;
            font-weight: 700;
            color: #0f172a;
        }
        .workload-hours span {
            font-size: 16px;
            color: #64748b;
            font-weight: 400;
        }
        .workload-status {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        .status-optimal {
            background: #d1fae5;
            color: #065f46;
        }
        .status-underload {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-overload {
            background: #fee2e2;
            color: #991b1b;
        }
        .workload-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 6px;
            margin: 15px 0;
            overflow: hidden;
        }
        .workload-bar-fill {
            height: 100%;
            border-radius: 6px;
        }
        .workload-bar-fill.optimal { background: #10b981; }
        .workload-bar-fill.underload { background: #3b82f6; }
        .workload-bar-fill.overload { background: #ef4444; }
        .workload-range {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #64748b;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-top: 15px;
        }
        .stat-item {
            display: table-cell;
            text-align: center;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }
        .stat-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
        }
        
        table.assignments {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.assignments th {
            background: #f8fafc;
            padding: 12px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }
        table.assignments td {
            padding: 12px 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        table.assignments tr:last-child td {
            border-bottom: none;
        }
        .subject-code {
            font-weight: 700;
            color: #0f172a;
        }
        .subject-name {
            font-size: 10px;
            color: #64748b;
        }
        .schedule-item {
            font-size: 10px;
            color: #374151;
            margin-bottom: 2px;
        }
        .schedule-day {
            font-weight: 600;
            text-transform: capitalize;
        }
        .hours-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #f1f5f9;
            border-radius: 4px;
            font-weight: 600;
            color: #0f172a;
        }
        
        .specializations {
            margin-top: 15px;
        }
        .spec-tag {
            display: inline-block;
            padding: 4px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 500;
            margin-right: 6px;
            margin-bottom: 6px;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
        
        .no-assignments {
            text-align: center;
            padding: 30px;
            color: #64748b;
            font-style: italic;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-text">Faculty<span>Workload</span></div>
        <h1>Faculty Workload Report</h1>
        <p>{{ $currentSemester?->name ?? 'Current Semester' }} - {{ $currentSemester?->academicYear?->name ?? date('Y') }}</p>
    </div>

    <!-- Profile Section -->
    <div class="section">
        <div class="section-title">Faculty Information</div>
        <div class="profile-card">
            <div class="profile-header">
                <div>
                    <div class="profile-name">{{ $faculty->name }}</div>
                    <div class="profile-email">{{ $faculty->email }}</div>
                </div>
            </div>
            <div class="profile-grid">
                <div class="profile-row">
                    <div class="profile-item">
                        <div class="profile-label">Employee ID</div>
                        <div class="profile-value">{{ $profile?->employee_id ?? '-' }}</div>
                    </div>
                    <div class="profile-item">
                        <div class="profile-label">Department</div>
                        <div class="profile-value">{{ $department?->name ?? 'Not Assigned' }}</div>
                    </div>
                    <div class="profile-item">
                        <div class="profile-label">Position</div>
                        <div class="profile-value">{{ $profile?->position ?? '-' }}</div>
                    </div>
                    <div class="profile-item">
                        <div class="profile-label">Employment Type</div>
                        <div class="profile-value" style="text-transform: capitalize;">{{ $profile?->employment_type ?? '-' }}</div>
                    </div>
                </div>
            </div>
            @if(count($specializations) > 0)
                <div class="specializations">
                    <div class="profile-label" style="margin-bottom: 8px;">Specializations</div>
                    @foreach($specializations as $spec)
                        @if(!empty(trim($spec)))
                            <span class="spec-tag">{{ trim($spec) }}</span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Workload Overview -->
    <div class="section">
        <div class="section-title">Workload Overview</div>
        <div class="workload-box">
            <div class="workload-header">
                <div class="workload-hours">{{ $currentLoad }} <span>hours/week</span></div>
                <div>
                    <span class="workload-status status-{{ strtolower($status) }}">{{ $status }}</span>
                </div>
            </div>
            
            @php
                $percentage = min(($currentLoad / max($maxHours, 1)) * 100, 100);
            @endphp
            <div class="workload-bar">
                <div class="workload-bar-fill {{ strtolower($status) }}" style="width: {{ $percentage }}%;"></div>
            </div>
            <div class="workload-range">
                <span>0 hours</span>
                <span>Min: {{ $minHours }}h</span>
                <span>Max: {{ $maxHours }}h</span>
            </div>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">{{ $assignments->count() }}</div>
                    <div class="stat-label">Subjects</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $assignments->pluck('section_id')->unique()->count() }}</div>
                    <div class="stat-label">Sections</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $assignments->sum(function($a) { return $a->subject->lecture_hours ?? 0; }) }}</div>
                    <div class="stat-label">Lecture Hours</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $assignments->sum(function($a) { return $a->subject->lab_hours ?? 0; }) }}</div>
                    <div class="stat-label">Lab Hours</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teaching Assignments -->
    <div class="section">
        <div class="section-title">Teaching Assignments</div>
        @if($assignments->count() > 0)
            <table class="assignments">
                <thead>
                    <tr>
                        <th style="width: 25%;">Subject</th>
                        <th style="width: 15%;">Section</th>
                        <th style="width: 35%;">Schedule</th>
                        <th style="width: 15%;">Room</th>
                        <th style="width: 10%; text-align: center;">Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments as $assignment)
                        <tr>
                            <td>
                                <div class="subject-code">{{ $assignment->subject->code }}</div>
                                <div class="subject-name">{{ $assignment->subject->name }}</div>
                            </td>
                            <td>{{ $assignment->section->name ?? 'N/A' }}</td>
                            <td>
                                @forelse($assignment->schedules as $schedule)
                                    <div class="schedule-item">
                                        <span class="schedule-day">{{ $schedule->day_of_week }}</span>
                                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - 
                                        {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                    </div>
                                @empty
                                    <span style="color: #94a3b8;">No schedule</span>
                                @endforelse
                            </td>
                            <td>{{ $assignment->room->name ?? '-' }}</td>
                            <td style="text-align: center;">
                                <span class="hours-badge">{{ $assignment->hours_per_week }}h</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-assignments">
                No teaching assignments for the current semester.
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Generated on {{ $generatedAt->format('F d, Y \a\t g:i A') }} | FacultyWorkload Management System</p>
        <p>This is an official document. Please keep for your records.</p>
    </div>
</body>
</html>
