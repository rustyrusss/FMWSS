@extends('layouts.app')

@section('title', 'Academic Years')
@section('subtitle', 'Manage academic years')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Search academic years..." onkeyup="filterTable()">
    </div>

    <a href="{{ route('academic-years.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add Academic Year
    </a>
</div>

<!-- Academic Years Table -->
<div class="card">
    <div class="table-wrapper">
        <table class="table" id="yearsTable">
            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Duration</th>
                    <th style="text-align: center;">Semesters</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($academicYears as $year)
                    <tr data-name="{{ strtolower($year->name) }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 52px; height: 52px; background: {{ $year->is_current ? '#fef3c7' : '#f1f5f9' }}; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 14px; font-weight: 700; color: {{ $year->is_current ? '#d97706' : '#64748b' }};">
                                        {{ substr($year->name, 0, 4) }}
                                    </span>
                                </div>
                                <div>
                                    <p style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">{{ $year->name }}</p>
                                    @if($year->is_current)
                                        <p style="font-size: 12px; color: #d97706; margin: 0;">Currently Active</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <p style="font-size: 14px; color: #374151; margin: 0;">{{ $year->start_date->format('M d, Y') }}</p>
                                <p style="font-size: 12px; color: #94a3b8; margin: 0;">to {{ $year->end_date->format('M d, Y') }}</p>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 20px; font-weight: 700; color: #0f172a;">{{ $year->semesters_count ?? $year->semesters->count() }}</span>
                            <p style="font-size: 12px; color: #64748b; margin: 0;">semesters</p>
                        </td>
                        <td style="text-align: center;">
                            @if($year->is_current)
                                <span class="badge badge-success">Current</span>
                            @else
                                <span class="badge badge-gray">Inactive</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                @if(!$year->is_current)
                                    <form method="POST" action="{{ route('academic-years.update', $year) }}" style="margin: 0;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $year->name }}">
                                        <input type="hidden" name="start_date" value="{{ $year->start_date->format('Y-m-d') }}">
                                        <input type="hidden" name="end_date" value="{{ $year->end_date->format('Y-m-d') }}">
                                        <input type="hidden" name="is_current" value="1">
                                        <button type="submit" class="btn btn-success btn-sm">Set Current</button>
                                    </form>
                                @endif
                                <a href="{{ route('academic-years.edit', $year) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('academic-years.destroy', $year) }}" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this academic year?')">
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
                                <div class="empty-state-title">No academic years found</div>
                                <div class="empty-state-text">Get started by creating your first academic year.</div>
                                <a href="{{ route('academic-years.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Academic Year</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($academicYears->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $academicYears->links() }}
    </div>
@endif

<script>
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#yearsTable tbody tr');
    
    rows.forEach(row => {
        if (!row.dataset.name) return;
        const name = row.dataset.name || '';
        row.style.display = name.includes(search) ? '' : 'none';
    });
}
</script>
@endsection