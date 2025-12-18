@extends('layouts.app')

@section('title', 'Workload Adjustments')
@section('subtitle', 'Manage workload adjustment requests')

@section('content')
<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <input type="text" placeholder="Search requests...">
    </div>
    
    <select class="filter-select" name="status" onchange="this.form.submit()">
        <option value="">All Status</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>

    <a href="{{ route('adjustments.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        New Request
    </a>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Pending</div>
                <div class="stat-card-value">{{ $adjustments->where('status', 'pending')->count() }}</div>
            </div>
            <div class="stat-card-icon" style="background: #fef3c7; color: #d97706;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Approved</div>
                <div class="stat-card-value">{{ $adjustments->where('status', 'approved')->count() }}</div>
            </div>
            <div class="stat-card-icon" style="background: #d1fae5; color: #059669;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Rejected</div>
                <div class="stat-card-value">{{ $adjustments->where('status', 'rejected')->count() }}</div>
            </div>
            <div class="stat-card-icon" style="background: #fee2e2; color: #dc2626;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Total Requests</div>
                <div class="stat-card-value">{{ $adjustments->count() }}</div>
            </div>
            <div class="stat-card-icon" style="background: #dbeafe; color: #2563eb;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Requests List -->
<div class="card">
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    @if(auth()->user()->hasAdminAccess())
                        <th>Faculty Member</th>
                    @endif
                    <th>Request Type</th>
                    <th>Details</th>
                    <th>Submitted</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($adjustments as $adjustment)
                    <tr>
                        @if(auth()->user()->hasAdminAccess())
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; font-weight: 600;">
                                        {{ strtoupper(substr($adjustment->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p style="font-weight: 500; color: #0f172a; margin: 0;">{{ $adjustment->user->name }}</p>
                                        <p style="font-size: 12px; color: #64748b; margin: 0;">{{ $adjustment->user->facultyProfile?->department?->name ?? 'No Department' }}</p>
                                    </div>
                                </div>
                            </td>
                        @endif
                        <td>
                            <span style="font-weight: 500; color: #0f172a;">{{ $adjustment->getTypeLabel() }}</span>
                        </td>
                        <td>
                            @if($adjustment->requested_hours)
                                <span style="color: #64748b;">{{ $adjustment->requested_hours }}h requested</span>
                            @else
                                <span style="color: #64748b;">{{ Str::limit($adjustment->reason, 40) }}</span>
                            @endif
                        </td>
                        <td>
                            <span style="color: #64748b;">{{ $adjustment->created_at->format('M d, Y') }}</span>
                            <br>
                            <span style="font-size: 12px; color: #94a3b8;">{{ $adjustment->created_at->format('g:i A') }}</span>
                        </td>
                        <td style="text-align: center;">
                            @php
                                $statusBadge = [
                                    'pending' => 'badge-warning',
                                    'approved' => 'badge-success',
                                    'rejected' => 'badge-danger',
                                ];
                            @endphp
                            <span class="badge {{ $statusBadge[$adjustment->status] ?? 'badge-gray' }}">
                                {{ ucfirst($adjustment->status) }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('adjustments.show', $adjustment) }}" class="btn btn-secondary btn-sm">
                                    View Details
                                </a>
                                @if(auth()->user()->hasAdminAccess() && $adjustment->status === 'pending')
                                    <form method="POST" action="{{ route('adjustments.approve', $adjustment) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" title="Quick Approve">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->hasAdminAccess() ? 6 : 5 }}">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="empty-state-title">No adjustment requests</div>
                                <div class="empty-state-text">Create a new request to adjust your workload.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($adjustments->hasPages())
    <div class="pagination">
        {{ $adjustments->links() }}
    </div>
@endif
@endsection