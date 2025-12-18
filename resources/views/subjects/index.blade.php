@extends('layouts.app')

@section('title', 'Subject Management')
@section('subtitle', 'Manage subjects and courses')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <input type="text" id="searchInput" placeholder="Search by name or code..." onkeyup="filterSubjects()">
    </div>
    
    <select class="filter-select" id="deptFilter" onchange="filterSubjects()">
        <option value="">All Departments</option>
        @foreach($departments ?? [] as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
        @endforeach
    </select>
    
    <select class="filter-select" id="typeFilter" onchange="filterSubjects()">
        <option value="">All Types</option>
        <option value="lecture">Lecture</option>
        <option value="laboratory">Laboratory</option>
        <option value="lecture-lab">Lecture + Lab</option>
    </select>

    <a href="{{ route('subjects.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Add Subject
    </a>
</div>

<!-- Subjects Grid -->
<div class="subject-grid" id="subjectsGrid">
    @forelse($subjects as $subject)
        <div class="subject-card" data-dept="{{ $subject->department_id }}" data-type="{{ $subject->type }}" data-name="{{ strtolower($subject->name . ' ' . $subject->code) }}">
            <div class="subject-card-color" style="background-color: {{ $subject->color ?? '#3b82f6' }};"></div>
            <div class="subject-card-body">
                <div class="subject-card-header">
                    <div>
                        <div class="subject-card-code">{{ $subject->code }}</div>
                        <div class="subject-card-name">{{ $subject->name }}</div>
                    </div>
                    <span class="badge {{ $subject->is_active ? 'badge-success' : 'badge-gray' }}">
                        {{ $subject->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <div class="subject-card-meta">
                    <span>{{ $subject->units }} units</span>
                    <span>{{ $subject->lecture_hours + $subject->lab_hours }}h/week</span>
                    <span style="text-transform: capitalize;">{{ str_replace('-', ' ', $subject->type) }}</span>
                </div>
                
                <div class="subject-card-dept">{{ $subject->department?->name ?? 'No Department' }}</div>
            </div>
            <div class="subject-card-footer">
                <a href="{{ route('subjects.show', $subject) }}" class="subject-card-link">
                    View Details 
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <div class="empty-state-icon">
                <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div class="empty-state-title">No subjects found</div>
            <div class="empty-state-text">Get started by creating your first subject.</div>
            <a href="{{ route('subjects.create') }}" class="btn btn-primary" style="margin-top: 16px;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Subject
            </a>
        </div>
    @endforelse
</div>

@if($subjects->hasPages())
    <div class="pagination">
        {{ $subjects->links() }}
    </div>
@endif

<script>
function filterSubjects() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const dept = document.getElementById('deptFilter').value;
    const type = document.getElementById('typeFilter').value;
    const cards = document.querySelectorAll('.subject-card');
    
    cards.forEach(card => {
        const name = card.dataset.name;
        const cardDept = card.dataset.dept;
        const cardType = card.dataset.type;
        
        const matchSearch = !search || name.includes(search);
        const matchDept = !dept || cardDept === dept;
        const matchType = !type || cardType === type;
        
        card.style.display = matchSearch && matchDept && matchType ? 'block' : 'none';
    });
}
</script>
@endsection