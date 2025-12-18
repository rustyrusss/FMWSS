@extends('layouts.app')

@section('title', 'Departments')
@section('subtitle', 'Manage academic departments')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Search departments..." onkeyup="filterTable()">
    </div>

    <a href="{{ route('departments.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add Department
    </a>
</div>

<!-- Departments Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="departmentsTable">
            <thead>
                <tr>
                    <th>Department</th>
                    <th style="text-align: center;">Faculty</th>
                    <th style="text-align: center;">Subjects</th>
                    <th style="text-align: center;">Sections</th>
                    <th>Workload Range</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    @php
                        $colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'];
                        $color = $colors[$loop->index % count($colors)];
                    @endphp
                    <tr data-name="{{ strtolower($dept->name . ' ' . $dept->code) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div style="width: 48px; height: 48px; background: {{ $color }}15; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: {{ $color }}; font-size: 13px; border: 2px solid {{ $color }}30;">
                                    {{ $dept->code }}
                                </div>
                                <div>
                                    <p style="font-size: 15px; font-weight: 600; color: #0f172a; margin: 0;">{{ $dept->name }}</p>
                                    <p style="font-size: 12px; color: #64748b; margin: 0;">Code: {{ $dept->code }}</p>
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 20px; font-weight: 700; color: #0f172a;">{{ $dept->faculty_profiles_count ?? $dept->facultyProfiles()->count() }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 20px; font-weight: 700; color: #0f172a;">{{ $dept->subjects_count ?? $dept->subjects()->count() }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 20px; font-weight: 700; color: #0f172a;">{{ $dept->sections_count ?? $dept->sections()->count() }}</span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="flex: 1; max-width: 120px;">
                                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-bottom: 4px;">
                                        <span>{{ $dept->min_hours_per_faculty }}h</span>
                                        <span>{{ $dept->max_hours_per_faculty }}h</span>
                                    </div>
                                    <div style="height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                                        <div style="width: 70%; height: 100%; background: {{ $color }}; border-radius: 999px;"></div>
                                    </div>
                                </div>
                                <span style="font-size: 13px; color: #64748b; white-space: nowrap;">hrs/week</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('departments.show', $dept) }}" class="btn btn-secondary btn-sm">View</a>
                                <a href="{{ route('departments.edit', $dept) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('departments.destroy', $dept) }}" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this department?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: #fee2e2; color: #dc2626;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div class="empty-state-title">No departments found</div>
                                <div class="empty-state-text">Get started by adding your first department.</div>
                                <a href="{{ route('departments.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Department</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($departments->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $departments->links() }}
    </div>
@endif

<script>
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#departmentsTable tbody tr');
    
    rows.forEach(row => {
        if (!row.dataset.name) return;
        const name = row.dataset.name || '';
        row.style.display = name.includes(search) ? '' : 'none';
    });
}
</script>
@endsection