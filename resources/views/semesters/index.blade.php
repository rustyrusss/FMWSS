@extends('layouts.app')

@section('title', 'Semesters')
@section('subtitle', 'Manage academic semesters')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Search semesters..." onkeyup="filterTable()">
    </div>
    
    <select class="filter-select" id="yearFilter" onchange="filterTable()">
        <option value="">All Academic Years</option>
        @foreach($academicYears ?? [] as $year)
            <option value="{{ $year->id }}">{{ $year->name }}</option>
        @endforeach
    </select>

    <a href="{{ route('semesters.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add Semester
    </a>
</div>

<!-- Semesters Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="semestersTable">
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>Academic Year</th>
                    <th>Duration</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($semesters as $semester)
                    <tr data-year="{{ $semester->academic_year_id }}" data-name="{{ strtolower($semester->name) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 44px; height: 44px; background: {{ $semester->is_current ? '#fef3c7' : '#f1f5f9' }}; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="22" height="22" fill="none" stroke="{{ $semester->is_current ? '#d97706' : '#64748b' }}" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p style="font-weight: 600; color: #0f172a; margin: 0;">{{ $semester->name }}</p>
                                    @if($semester->is_current)
                                        <p style="font-size: 12px; color: #d97706; margin: 0;">Currently Active</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight: 500; color: #374151;">{{ $semester->academicYear->name }}</span>
                        </td>
                        <td>
                            <div>
                                <p style="font-size: 14px; color: #374151; margin: 0;">{{ $semester->start_date->format('M d, Y') }}</p>
                                <p style="font-size: 12px; color: #94a3b8; margin: 0;">to {{ $semester->end_date->format('M d, Y') }}</p>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            @if($semester->is_current)
                                <span class="badge badge-success">Current</span>
                            @else
                                <span class="badge badge-gray">Inactive</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                @if(!$semester->is_current)
                                    <form method="POST" action="{{ route('semesters.set-current', $semester) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Set Current</button>
                                    </form>
                                @endif
                                <a href="{{ route('semesters.edit', $semester) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('semesters.destroy', $semester) }}" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this semester?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: #fee2e2; color: #dc2626;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="empty-state-title">No semesters found</div>
                                <div class="empty-state-text">Get started by creating your first semester.</div>
                                <a href="{{ route('semesters.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Semester</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($semesters->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $semesters->links() }}
    </div>
@endif

<script>
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const year = document.getElementById('yearFilter').value;
    const rows = document.querySelectorAll('#semestersTable tbody tr');
    
    rows.forEach(row => {
        if (!row.dataset.name) return;
        const name = row.dataset.name || '';
        const rowYear = row.dataset.year || '';
        
        const matchSearch = !search || name.includes(search);
        const matchYear = !year || rowYear === year;
        
        row.style.display = matchSearch && matchYear ? '' : 'none';
    });
}
</script>
@endsection