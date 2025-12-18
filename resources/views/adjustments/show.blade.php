@extends('layouts.app')

@section('title', 'Adjustment Request Details')
@section('subtitle', 'View workload adjustment request')

@section('content')
<div style="max-width: 900px;">
    <!-- Request Card -->
    <div class="card" style="margin-bottom: 24px;">
        <!-- Status Header -->
        <div style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); padding: 24px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h3 style="color: white; font-size: 18px; font-weight: 600; margin: 0;">{{ $adjustment->getTypeLabel() }}</h3>
                <p style="color: #94a3b8; font-size: 14px; margin-top: 4px;">{{ $adjustment->semester->name }} - {{ $adjustment->semester->academicYear->name }}</p>
            </div>
            @php
                $statusColors = [
                    'pending' => 'background: #fef3c7; color: #92400e;',
                    'approved' => 'background: #d1fae5; color: #065f46;',
                    'rejected' => 'background: #fee2e2; color: #991b1b;',
                ];
            @endphp
            <span style="padding: 8px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; {{ $statusColors[$adjustment->status] ?? '' }}">
                {{ ucfirst($adjustment->status) }}
            </span>
        </div>

        <div style="padding: 24px;">
            <!-- Faculty Info (Admin View) -->
            @if(auth()->user()->hasAdminAccess())
                <div style="display: flex; align-items: center; gap: 16px; padding-bottom: 24px; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; font-weight: 600;">
                        {{ strtoupper(substr($adjustment->user->name, 0, 2)) }}
                    </div>
                    <div style="flex: 1;">
                        <p style="font-size: 18px; font-weight: 600; color: #0f172a; margin: 0;">{{ $adjustment->user->name }}</p>
                        <p style="font-size: 14px; color: #64748b; margin-top: 4px;">{{ $adjustment->user->facultyProfile?->position ?? 'Faculty' }} - {{ $adjustment->user->facultyProfile?->department?->name ?? 'No Department' }}</p>
                    </div>
                    <a href="{{ route('faculty.show', $adjustment->user) }}" class="btn btn-secondary btn-sm">View Profile →</a>
                </div>
            @endif

            <!-- Workload Info -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                <div style="padding: 20px; background: #f8fafc; border-radius: 12px;">
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 8px;">Current Workload</p>
                    <p style="font-size: 32px; font-weight: 700; color: #0f172a; margin: 0;">{{ $currentWorkload['total_hours'] ?? 0 }}h <span style="font-size: 14px; font-weight: 400; color: #64748b;">/ week</span></p>
                    @php
                        $status = $currentWorkload['status'] ?? 'underload';
                        $statusBadge = [
                            'optimal' => 'badge-success',
                            'underload' => 'badge-info',
                            'overload' => 'badge-danger',
                        ];
                    @endphp
                    <span class="badge {{ $statusBadge[$status] ?? 'badge-gray' }}" style="margin-top: 12px;">{{ ucfirst($status) }}</span>
                </div>

                @if($adjustment->requested_hours)
                    <div style="padding: 20px; background: #fffbeb; border-radius: 12px;">
                        <p style="font-size: 13px; color: #92400e; margin-bottom: 8px;">Requested Hours</p>
                        <p style="font-size: 32px; font-weight: 700; color: #d97706; margin: 0;">{{ $adjustment->requested_hours }}h</p>
                        @php
                            $diff = $adjustment->requested_hours - ($currentWorkload['total_hours'] ?? 0);
                        @endphp
                        <span style="display: inline-block; margin-top: 12px; font-size: 13px; color: {{ $diff > 0 ? '#059669' : '#dc2626' }};">
                            {{ $diff > 0 ? '+' : '' }}{{ $diff }}h from current
                        </span>
                    </div>
                @endif
            </div>

            <!-- Reason -->
            <div style="margin-bottom: 24px;">
                <p style="font-size: 13px; color: #64748b; margin-bottom: 8px;">Reason / Justification</p>
                <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border-left: 4px solid var(--primary);">
                    <p style="color: #374151; line-height: 1.7; margin: 0; white-space: pre-wrap;">{{ $adjustment->reason }}</p>
                </div>
            </div>

            <!-- Admin Notes (if exists) -->
            @if($adjustment->admin_notes)
                <div style="margin-bottom: 24px;">
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 8px;">Admin Response</p>
                    <div style="padding: 16px; background: {{ $adjustment->status === 'approved' ? '#ecfdf5' : '#fef2f2' }}; border-radius: 12px; border-left: 4px solid {{ $adjustment->status === 'approved' ? '#10b981' : '#ef4444' }};">
                        <p style="color: #374151; line-height: 1.7; margin: 0; white-space: pre-wrap;">{{ $adjustment->admin_notes }}</p>
                        @if($adjustment->approver)
                            <p style="font-size: 12px; color: #64748b; margin-top: 12px;">— {{ $adjustment->approver->name }}, {{ $adjustment->approved_at->format('M d, Y g:i A') }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Timestamps -->
            <div style="display: flex; gap: 24px; font-size: 13px; color: #64748b;">
                <span>📅 Submitted: {{ $adjustment->created_at->format('M d, Y g:i A') }}</span>
                @if($adjustment->approved_at)
                    <span>✓ Processed: {{ $adjustment->approved_at->format('M d, Y g:i A') }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Admin Actions -->
    @if(auth()->user()->hasAdminAccess() && $adjustment->status === 'pending')
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Process Request</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <!-- Approve Section -->
                    <div style="padding: 24px; background: #f0fdf4; border-radius: 12px; border: 2px solid #bbf7d0;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                            <div style="width: 44px; height: 44px; background: #dcfce7; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #16a34a;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 600; color: #166534; margin: 0;">Approve Request</h4>
                                <p style="font-size: 13px; color: #16a34a; margin: 0;">Grant this workload adjustment</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('adjustments.approve', $adjustment) }}">
                            @csrf
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #166534; margin-bottom: 8px;">Notes (optional)</label>
                                <textarea name="admin_notes" rows="3" class="form-textarea" placeholder="Add any notes for the faculty member..." style="border-color: #bbf7d0; background: white;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve Request
                            </button>
                        </form>
                    </div>

                    <!-- Reject Section -->
                    <div style="padding: 24px; background: #fef2f2; border-radius: 12px; border: 2px solid #fecaca;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                            <div style="width: 44px; height: 44px; background: #fee2e2; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #dc2626;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 style="font-size: 16px; font-weight: 600; color: #991b1b; margin: 0;">Reject Request</h4>
                                <p style="font-size: 13px; color: #dc2626; margin: 0;">Decline this workload adjustment</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('adjustments.reject', $adjustment) }}">
                            @csrf
                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 14px; font-weight: 500; color: #991b1b; margin-bottom: 8px;">Reason for Rejection *</label>
                                <textarea name="admin_notes" rows="3" required class="form-textarea" placeholder="Explain why this request is being rejected..." style="border-color: #fecaca; background: white;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger" style="width: 100%;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Reject Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Cancel Action (for faculty) -->
    @if($adjustment->user_id === auth()->id() && $adjustment->status === 'pending')
        <div style="display: flex; justify-content: flex-end; margin-bottom: 24px;">
            <form method="POST" action="{{ route('adjustments.destroy', $adjustment) }}" onsubmit="return confirm('Are you sure you want to cancel this request?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Cancel Request
                </button>
            </form>
        </div>
    @endif

    <!-- Back Link -->
    <a href="{{ route('adjustments.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-size: 14px;">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Adjustments
    </a>
</div>
@endsection