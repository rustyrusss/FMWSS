@extends('layouts.app')

@section('title', 'Room Management')
@section('subtitle', 'Manage classrooms and laboratories')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <input type="text" id="searchInput" placeholder="Search rooms..." onkeyup="filterRooms()">
    </div>
    
    <select class="filter-select" id="buildingFilter" onchange="filterRooms()">
        <option value="">All Buildings</option>
        @foreach($buildings ?? [] as $building)
            <option value="{{ $building }}">{{ $building }}</option>
        @endforeach
    </select>
    
    <select class="filter-select" id="typeFilter" onchange="filterRooms()">
        <option value="">All Types</option>
        <option value="lecture">Lecture Room</option>
        <option value="laboratory">Laboratory</option>
        <option value="both">Both</option>
    </select>

    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Add Room
    </a>
</div>

<!-- Rooms Grid -->
<div class="subject-grid" id="roomsGrid">
    @forelse($rooms ?? [] as $room)
        @php
            $typeColors = [
                'lecture' => '#3b82f6',
                'laboratory' => '#10b981',
                'both' => '#8b5cf6',
            ];
            $typeLabels = [
                'lecture' => 'Lecture Room',
                'laboratory' => 'Laboratory',
                'both' => 'Lecture + Lab',
            ];
        @endphp
        <div class="subject-card" data-building="{{ strtolower($room->building) }}" data-type="{{ $room->type }}" data-name="{{ strtolower($room->name . ' ' . $room->building) }}">
            <div class="subject-card-color" style="background-color: {{ $typeColors[$room->type] ?? '#6b7280' }};"></div>
            <div class="subject-card-body">
                <div class="subject-card-header">
                    <div>
                        <div class="subject-card-code">{{ $room->name }}</div>
                        <div class="subject-card-name">{{ $room->building }}</div>
                    </div>
                    <span class="badge {{ $room->is_available ? 'badge-success' : 'badge-gray' }}">
                        {{ $room->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </div>
                
                <div class="subject-card-meta">
                    <span style="display: flex; align-items: center; gap: 4px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ $room->capacity }} seats
                    </span>
                    <span style="display: flex; align-items: center; gap: 4px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        {{ $room->floor ?? 'N/A' }}
                    </span>
                </div>
                
                <div style="margin-top: 12px;">
                    <span class="badge" style="background: {{ $typeColors[$room->type] ?? '#6b7280' }}20; color: {{ $typeColors[$room->type] ?? '#6b7280' }};">
                        {{ $typeLabels[$room->type] ?? $room->type }}
                    </span>
                </div>
            </div>
            <div class="subject-card-footer" style="display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('rooms.show', $room) }}" class="subject-card-link">
                    View Schedule
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="{{ route('rooms.edit', $room) }}" style="color: #64748b; font-size: 14px; text-decoration: none;">Edit</a>
            </div>
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <div class="empty-state-icon">
                <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div class="empty-state-title">No rooms found</div>
            <div class="empty-state-text">Get started by adding your first room.</div>
            <a href="{{ route('rooms.create') }}" class="btn btn-primary" style="margin-top: 16px;">Add Room</a>
        </div>
    @endforelse
</div>

<script>
function filterRooms() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const building = document.getElementById('buildingFilter').value.toLowerCase();
    const type = document.getElementById('typeFilter').value;
    const cards = document.querySelectorAll('.subject-card');
    
    cards.forEach(card => {
        const name = card.dataset.name || '';
        const cardBuilding = card.dataset.building || '';
        const cardType = card.dataset.type || '';
        
        const matchSearch = !search || name.includes(search);
        const matchBuilding = !building || cardBuilding.includes(building);
        const matchType = !type || cardType === type;
        
        card.style.display = matchSearch && matchBuilding && matchType ? 'block' : 'none';
    });
}
</script>
@endsection