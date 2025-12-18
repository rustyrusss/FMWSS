<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'teaching_assignment_id',
        'room_id',
        'day',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function getDurationInHoursAttribute(): float
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);
        return $end->diffInMinutes($start) / 60;
    }

    public function getTimeRangeAttribute(): string
    {
        return date('g:i A', strtotime($this->start_time)) . ' - ' . 
               date('g:i A', strtotime($this->end_time));
    }

    public function getDayLabelAttribute(): string
    {
        return ucfirst($this->day);
    }

    public function hasConflictWith(Schedule $other): bool
    {
        if ($this->day !== $other->day) {
            return false;
        }

        $thisStart = \Carbon\Carbon::parse($this->start_time);
        $thisEnd = \Carbon\Carbon::parse($this->end_time);
        $otherStart = \Carbon\Carbon::parse($other->start_time);
        $otherEnd = \Carbon\Carbon::parse($other->end_time);

        return $thisStart < $otherEnd && $thisEnd > $otherStart;
    }

    public static function checkFacultyConflict($userId, $day, $startTime, $endTime, $excludeId = null): bool
    {
        $query = self::whereHas('teachingAssignment', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->where('status', 'approved');
        })
        ->where('day', $day)
        ->where(function ($q) use ($startTime, $endTime) {
            $q->where(function ($q2) use ($startTime, $endTime) {
                $q2->where('start_time', '<', $endTime)
                   ->where('end_time', '>', $startTime);
            });
        });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public static function checkRoomConflict($roomId, $day, $startTime, $endTime, $excludeId = null): bool
    {
        $query = self::where('room_id', $roomId)
            ->whereHas('teachingAssignment', function ($q) {
                $q->where('status', 'approved');
            })
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<', $endTime)
                       ->where('end_time', '>', $startTime);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
