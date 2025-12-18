<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Faculty Workload Summary Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #1e293b;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #f59e0b;
        }
        .header h1 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 11px;
            color: #64748b;
        }
        .logo-text {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .logo-text span {
            color: #f59e0b;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-item {
            display: table-cell;
            text-align: center;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .summary-value {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }
        .summary-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-item.optimal .summary-value { color: #059669; }
        .summary-item.underload .summary-value { color: #2563eb; }
        .summary-item.overload .summary-value { color: #dc2626; }
        
        table.faculty-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.faculty-table th {
            background: #1e293b;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.faculty-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        table.faculty-table tr:nth-child(even) {
            background: #f8fafc;
        }
        table.faculty-table tr:hover {
            background: #f1f5f9;
        }
        
        .faculty-name {
            font-weight: 600;
            color: #0f172a;
        }
        .faculty-email {
            font-size: 9px;
            color: #64748b;
        }
        .dept-badge {
            display: inline-block;
            padding: 3px 8px;
            background: #e2e8f0;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 500;
            color: #475569;
        }
        .hours-display {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .hours-max {
            font-size: 9px;
            color: #64748b;
        }
        .progress-bar {
            width: 80px;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 4px;
        }
        .progress-fill {
            height: 100%;
            border-radius: 4px;
        }
        .progress-fill.optimal { background: #10b981; }
        .progress-fill.underload { background: #3b82f6; }
        .progress-fill.overload { background: #ef4444; }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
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
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .department-header {
            background: #f59e0b;
            color: white;
            padding: 8px 12px;
            font-weight: 600;
            font-size: 11px;
            margin-top: 15px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-text">Faculty<span>Workload</span></div>
        <h1>Faculty Workload Summary Report</h1>
        <p>
            {{ $currentSemester?->name ?? 'Current Semester' }} - {{ $currentSemester?->academicYear?->name ?? date('Y') }}
            @if($department)
                | {{ $department->name }}
            @endif
        </p>
    </div>

    <!-- Summary Statistics -->
    @php
        $totalFaculty = $facultyMembers->count();
        $optimalCount = $facultyMembers->where('status', 'Optimal')->count();
        $underloadCount = $facultyMembers->where('status', 'Underload')->count();
        $overloadCount = $facultyMembers->where('status', 'Overload')->count();
        $totalHours = $facultyMembers->sum('currentLoad');
        $avgHours = $totalFaculty > 0 ? round($totalHours / $totalFaculty, 1) : 0;
    @endphp
    
    <div class="summary-grid">
        <div class="summary-item">
            <div class="summary-value">{{ $totalFaculty }}</div>
            <div class="summary-label">Total Faculty</div>
        </div>
        <div class="summary-item optimal">
            <div class="summary-value">{{ $optimalCount }}</div>
            <div class="summary-label">Optimal Load</div>
        </div>
        <div class="summary-item underload">
            <div class="summary-value">{{ $underloadCount }}</div>
            <div class="summary-label">Underload</div>
        </div>
        <div class="summary-item overload">
            <div class="summary-value">{{ $overloadCount }}</div>
            <div class="summary-label">Overload</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $avgHours }}</div>
            <div class="summary-label">Avg Hours</div>
        </div>
    </div>

    <!-- Faculty Table -->
    <table class="faculty-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 22%;">Faculty Member</th>
                <th style="width: 18%;">Department</th>
                <th style="width: 15%;">Position</th>
                <th style="width: 12%;">Type</th>
                <th style="width: 15%;">Current Load</th>
                <th style="width: 13%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($facultyMembers as $index => $item)
                @php
                    $percentage = min(($item['currentLoad'] / max($item['maxHours'], 1)) * 100, 100);
                @endphp
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
                    <td>
                        <div class="faculty-name">{{ $item['faculty']->name }}</div>
                        <div class="faculty-email">{{ $item['faculty']->email }}</div>
                    </td>
                    <td>
                        @if($item['department'])
                            <span class="dept-badge">{{ $item['department']->code }}</span>
                            {{ $item['department']->name }}
                        @else
                            <span style="color: #94a3b8;">Not Assigned</span>
                        @endif
                    </td>
                    <td>{{ $item['profile']?->position ?? '-' }}</td>
                    <td style="text-transform: capitalize;">{{ $item['profile']?->employment_type ?? '-' }}</td>
                    <td>
                        <div class="hours-display">{{ $item['currentLoad'] }}h <span class="hours-max">/ {{ $item['maxHours'] }}h</span></div>
                        <div class="progress-bar">
                            <div class="progress-fill {{ strtolower($item['status']) }}" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-{{ strtolower($item['status']) }}">{{ $item['status'] }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #64748b;">
                        No faculty members found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Generated on {{ $generatedAt->format('F d, Y \a\t g:i A') }} | FacultyWorkload Management System</p>
        <p>This report contains {{ $totalFaculty }} faculty member(s) | Total teaching hours: {{ $totalHours }}h</p>
    </div>
</body>
</html>
