@extends('layouts.app')

@section('title', 'Teaching Assignments')
@section('subtitle', 'Manage faculty teaching assignments and schedules')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Search by faculty, subject, or section..." onkeyup="filterTable()">
    </div>
    
    <select class="filter-select" id="semesterFilter" onchange="filterTable()">
        @foreach($semesters as $sem)
            <option value="{{ $sem->id }}" {{ ($selectedSemester?->id ?? '') == $sem->id ? 'selected' : '' }}>
                {{ $sem->name }} - {{ $sem->academicYear->name }}
            </option>
        @endforeach
    </select>

    <select class="filter-select" id="facultyFilter" onchange="filterTable()">
        <option value="">All Faculty</option>
        @foreach($facultyList as $fac)
            <option value="{{ $fac->id }}" {{ request('faculty') == $fac->id ? 'selected' : '' }}>{{ $fac->name }}</option>
        @endforeach
    </select>

    <a href="{{ route('assignments.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add Assignment
    </a>
</div>

<!-- Assignments Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="assignmentsTable">
            <thead>
                <tr>
                    <th>Faculty</th>
                    <th>Subject</th>
                    <th>Section</th>
                    <th>Schedule</th>
                    <th style="text-align: center;">Hours</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assignment)
                    <tr data-faculty="{{ $assignment->user_id }}" data-search="{{ strtolower($assignment->user->name . ' ' . $assignment->subject->code . ' ' . $assignment->subject->name . ' ' . $assignment->section->name) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ $assignment->user->profile_photo_url }}" alt="{{ $assignment->user->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 2px solid #f1f5f9;">
                                <div>
                                    <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $assignment->user->name }}</p>
                                    <p style="font-size: 12px; color: #94a3b8; margin: 0;">Faculty</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 4px; height: 44px; border-radius: 4px; background-color: {{ $assignment->subject->color }};"></div>
                                <div>
                                    <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $assignment->subject->code }}</p>
                                    <p style="font-size: 12px; color: #64748b; margin: 0;">{{ Str::limit($assignment->subject->name, 30) }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: #f1f5f9; padding: 6px 12px; border-radius: 8px;">
                                <svg width="16" height="16" fill="none" stroke="#64748b" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span style="font-weight: 500; color: #374151; font-size: 14px;">{{ $assignment->section->program }} - {{ $assignment->section->name }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <svg width="16" height="16" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span style="font-size: 14px; color: #374151;">{{ $assignment->schedule_string }}</span>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span style="display: inline-flex; align-items: center; background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 14px;">
                                {{ $assignment->hours_per_week }}h
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($assignment->status === 'approved')
                                <span class="badge badge-success">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 4px;"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Approved
                                </span>
                            @elseif($assignment->status === 'pending')
                                <span class="badge badge-warning">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 4px;"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                                    Pending
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 4px;"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                    Rejected
                                </span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-secondary btn-sm" title="View Details">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-secondary btn-sm" title="Edit Assignment">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div class="empty-state-title">No teaching assignments found</div>
                                <div class="empty-state-text">Get started by creating your first assignment.</div>
                                <a href="{{ route('assignments.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Assignment</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($assignments->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $assignments->links() }}
    </div>
@endif

<script>
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const faculty = document.getElementById('facultyFilter').value;
    const rows = document.querySelectorAll('#assignmentsTable tbody tr');
    
    rows.forEach(row => {
        if (!row.dataset.search) return;
        const searchText = row.dataset.search || '';
        const rowFaculty = row.dataset.faculty || '';
        
        const matchSearch = !search || searchText.includes(search);
        const matchFaculty = !faculty || rowFaculty === faculty;
        
        row.style.display = matchSearch && matchFaculty ? '' : 'none';
    });
}
</script>
@endsection