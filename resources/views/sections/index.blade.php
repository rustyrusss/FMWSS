@extends('layouts.app')

@section('title', 'Section Management')
@section('subtitle', 'Manage class sections')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <input type="text" id="searchInput" placeholder="Search sections..." onkeyup="filterSections()">
    </div>
    
    <select class="filter-select" id="deptFilter" onchange="filterSections()">
        <option value="">All Departments</option>
        @foreach($departments ?? [] as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
        @endforeach
    </select>
    
    <select class="filter-select" id="yearFilter" onchange="filterSections()">
        <option value="">All Year Levels</option>
        <option value="1st Year">1st Year</option>
        <option value="2nd Year">2nd Year</option>
        <option value="3rd Year">3rd Year</option>
        <option value="4th Year">4th Year</option>
    </select>

    <a href="{{ route('sections.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Add Section
    </a>
</div>

<!-- Sections Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="sectionsTable">
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Program</th>
                    <th>Year Level</th>
                    <th>Department</th>
                    <th style="text-align: center;">Max Students</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sections ?? [] as $section)
                    <tr data-dept="{{ $section->department_id }}" data-year="{{ $section->year_level }}" data-name="{{ strtolower($section->program . ' ' . $section->name) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 44px; height: 44px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #475569; font-size: 14px;">
                                    {{ $section->name }}
                                </div>
                                <span style="font-weight: 600; color: #0f172a;">{{ $section->program }} - {{ $section->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight: 500; color: #374151;">{{ $section->program }}</span>
                        </td>
                        <td>
                            @php
                                $yearColors = [
                                    '1st Year' => '#3b82f6',
                                    '2nd Year' => '#10b981',
                                    '3rd Year' => '#f59e0b',
                                    '4th Year' => '#8b5cf6',
                                ];
                                $yearColor = $yearColors[$section->year_level] ?? '#6b7280';
                            @endphp
                            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: {{ $yearColor }}15; color: {{ $yearColor }}; border-radius: 6px; font-size: 13px; font-weight: 500;">
                                {{ $section->year_level }}
                            </span>
                        </td>
                        <td>
                            <span style="color: #64748b;">{{ $section->department?->name ?? 'Not Assigned' }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-weight: 600; color: #0f172a;">{{ $section->max_students ?? 0 }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ $section->is_active ? 'badge-success' : 'badge-gray' }}">
                                {{ $section->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('sections.show', $section) }}" class="btn btn-secondary btn-sm">View</a>
                                <a href="{{ route('sections.edit', $section) }}" class="btn btn-secondary btn-sm">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <div class="empty-state-title">No sections found</div>
                                <div class="empty-state-text">Get started by adding your first section.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($sections ?? collect(), 'hasPages') && $sections->hasPages())
    <div class="pagination">
        {{ $sections->links() }}
    </div>
@endif

<script>
function filterSections() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const dept = document.getElementById('deptFilter').value;
    const year = document.getElementById('yearFilter').value;
    const rows = document.querySelectorAll('#sectionsTable tbody tr');
    
    rows.forEach(row => {
        const name = row.dataset.name || '';
        const rowDept = row.dataset.dept || '';
        const rowYear = row.dataset.year || '';
        
        const matchSearch = !search || name.includes(search);
        const matchDept = !dept || rowDept === dept;
        const matchYear = !year || rowYear === year;
        
        row.style.display = matchSearch && matchDept && matchYear ? '' : 'none';
    });
}
</script>
@endsection