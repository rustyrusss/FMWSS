<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkloadHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'semester_id',
        'total_hours',
        'lecture_hours',
        'lab_hours',
        'subjects_count',
        'sections_count',
        'status',
        'recorded_at',
    ];

    protected $casts = [
        'total_hours' => 'integer',
        'lecture_hours' => 'integer',
        'lab_hours' => 'integer',
        'subjects_count' => 'integer',
        'sections_count' => 'integer',
        'recorded_at' => 'date',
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

    public static function recordForFaculty(User $user, Semester $semester): self
    {
        $assignments = $user->teachingAssignments()
            ->where('semester_id', $semester->id)
            ->where('status', 'approved')
            ->with('subject')
            ->get();

        $totalHours = $assignments->sum('hours_per_week');
        $lectureHours = $assignments->sum(fn($a) => $a->subject->lecture_hours);
        $labHours = $assignments->sum(fn($a) => $a->subject->lab_hours);
        $subjectsCount = $assignments->pluck('subject_id')->unique()->count();
        $sectionsCount = $assignments->pluck('section_id')->unique()->count();

        // Determine status based on department settings
        $profile = $user->facultyProfile;
        $department = $profile?->department;
        $minHours = $department?->min_hours_per_faculty ?? 12;
        $maxHours = $department?->max_hours_per_faculty ?? 21;

        $status = 'optimal';
        if ($totalHours < $minHours) {
            $status = 'underload';
        } elseif ($totalHours > $maxHours) {
            $status = 'overload';
        }

        return self::updateOrCreate(
            [
                'user_id' => $user->id,
                'semester_id' => $semester->id,
                'recorded_at' => now()->toDateString(),
            ],
            [
                'total_hours' => $totalHours,
                'lecture_hours' => $lectureHours,
                'lab_hours' => $labHours,
                'subjects_count' => $subjectsCount,
                'sections_count' => $sectionsCount,
                'status' => $status,
            ]
        );
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'underload' => 'bg-blue-100 text-blue-800',
            'optimal' => 'bg-green-100 text-green-800',
            'overload' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusIcon(): string
    {
        return match($this->status) {
            'underload' => 'arrow-down',
            'optimal' => 'check-circle',
            'overload' => 'exclamation-triangle',
            default => 'info-circle',
        };
    }
}
