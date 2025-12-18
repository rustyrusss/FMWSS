@extends('layouts.app')

@section('title', 'Faculty Management')
@section('subtitle', 'Manage faculty members and their profiles')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Search faculty..." onkeyup="filterFaculty()">
    </div>
    
    <select class="filter-select" id="deptFilter" onchange="filterFaculty()">
        <option value="">All Departments</option>
        @php
            $allDepartments = \App\Models\Department::orderBy('name')->get();
        @endphp
        @foreach($allDepartments as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
        @endforeach
    </select>
    
    <select class="filter-select" id="statusFilter" onchange="filterFaculty()">
        <option value="">All Status</option>
        <option value="optimal">Optimal</option>
        <option value="underload">Underload</option>
        <option value="overload">Overload</option>
    </select>

    <a href="{{ route('faculty.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        Add Faculty
    </a>
</div>

<!-- Faculty Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="facultyTable">
            <thead>
                <tr>
                    <th>Faculty Member</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th style="text-align: center;">Current Load</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faculty as $member)
                    @php
                        $profile = $member->facultyProfile;
                        $department = $profile?->department;
                        
                        // Calculate current workload from teaching assignments in current semester
                        $currentLoad = $member->teachingAssignments()
                            ->whereHas('semester', function($q) {
                                $q->where('is_current', true);
                            })->sum('hours_per_week');
                        
                        $minHours = $department?->min_hours_per_faculty ?? 12;
                        $maxHours = $department?->max_hours_per_faculty ?? 21;
                        
                        // Determine status
                        if ($currentLoad < $minHours) {
                            $status = 'underload';
                            $statusBadge = 'badge-info';
                            $barColor = '#3b82f6';
                        } elseif ($currentLoad > $maxHours) {
                            $status = 'overload';
                            $statusBadge = 'badge-danger';
                            $barColor = '#ef4444';
                        } else {
                            $status = 'optimal';
                            $statusBadge = 'badge-success';
                            $barColor = '#10b981';
                        }
                        
                        $percentage = min(($currentLoad / max($maxHours, 1)) * 100, 100);
                    @endphp
                    <tr data-dept="{{ $department?->id }}" data-status="{{ $status }}" data-name="{{ strtolower($member->name . ' ' . $member->email) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; color: white; font-size: 16px; font-weight: 600;">
                                    {{ strtoupper(substr($member->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $member->name }}</p>
                                    <p style="font-size: 13px; color: #64748b; margin: 0;">{{ $member->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color: #374151;">{{ $department?->name ?? 'Not Assigned' }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 500; color: #0f172a;">{{ $profile?->position ?? 'N/A' }}</span>
                            <br>
                            <span style="font-size: 12px; color: #64748b; text-transform: capitalize;">{{ $profile?->employment_type ?? 'N/A' }}</span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; flex-direction: column; align-items: center;">
                                <div>
                                    <span style="font-size: 24px; font-weight: 700; color: #0f172a;">{{ $currentLoad }}</span>
                                    <span style="font-size: 13px; color: #64748b;">/ {{ $maxHours }}h</span>
                                </div>
                                <div style="width: 80px; height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-top: 8px;">
                                    <div style="width: {{ $percentage }}%; height: 100%; background: {{ $barColor }}; border-radius: 999px;"></div>
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ $statusBadge }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('faculty.show', $member) }}" class="btn btn-secondary btn-sm">View</a>
                                <a href="{{ route('faculty.edit', $member) }}" class="btn btn-secondary btn-sm">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div class="empty-state-title">No faculty members found</div>
                                <div class="empty-state-text">Get started by adding your first faculty member.</div>
                                <a href="{{ route('faculty.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Faculty</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($faculty, 'hasPages') && $faculty->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $faculty->links() }}
    </div>
@endif

<script>
function filterFaculty() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const dept = document.getElementById('deptFilter').value;
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#facultyTable tbody tr');
    
    rows.forEach(row => {
        if (!row.dataset.name) return;
        const name = row.dataset.name || '';
        const rowDept = row.dataset.dept || '';
        const rowStatus = row.dataset.status || '';
        
        const matchSearch = !search || name.includes(search);
        const matchDept = !dept || rowDept === dept;
        const matchStatus = !status || rowStatus === status;
        
        row.style.display = matchSearch && matchDept && matchStatus ? '' : 'none';
    });
}
</script>
@endsection