<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkloadAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'semester_id',
        'type',
        'reason',
        'requested_hours',
        'status',
        'approved_by',
        'approved_at',
        'admin_notes',
    ];

    protected $casts = [
        'requested_hours' => 'integer',
        'approved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approve(User $approver, ?string $notes = null): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);

        // Create notification for the faculty
        NotificationCustom::create([
            'user_id' => $this->user_id,
            'title' => 'Workload Adjustment Approved',
            'message' => 'Your workload adjustment request has been approved.',
            'type' => 'success',
            'link' => route('adjustments.show', $this),
        ]);
    }

    public function reject(User $approver, ?string $notes = null): void
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);

        // Create notification for the faculty
        NotificationCustom::create([
            'user_id' => $this->user_id,
            'title' => 'Workload Adjustment Rejected',
            'message' => 'Your workload adjustment request has been rejected.' . ($notes ? ' Reason: ' . $notes : ''),
            'type' => 'warning',
            'link' => route('adjustments.show', $this),
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'increase' => 'Request Load Increase',
            'decrease' => 'Request Load Decrease',
            'reassign' => 'Request Reassignment',
            'leave' => 'Leave Request',
            'other' => 'Other Request',
            default => ucfirst($this->type),
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
