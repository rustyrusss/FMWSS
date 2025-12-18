<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeachingAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'section_id',
        'semester_id',
        'room_id',
        'hours_per_week',
        'status',
        'notes',
    ];

    protected $casts = [
        'hours_per_week' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForSemester($query, $semesterId)
    {
        return $query->where('semester_id', $semesterId);
    }

    public function scopeForFaculty($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getScheduleStringAttribute(): string
    {
        $schedules = $this->schedules;
        if ($schedules->isEmpty()) {
            return 'No schedule set';
        }

        return $schedules->map(function ($schedule) {
            return ucfirst(substr($schedule->day, 0, 3)) . ' ' . 
                   date('g:i A', strtotime($schedule->start_time)) . '-' . 
                   date('g:i A', strtotime($schedule->end_time));
        })->join(', ');
    }
}
