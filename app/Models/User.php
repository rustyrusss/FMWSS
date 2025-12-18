<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function facultyProfile(): HasOne
    {
        return $this->hasOne(FacultyProfile::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function workloadAdjustments(): HasMany
    {
        return $this->hasMany(WorkloadAdjustment::class);
    }

    public function workloadHistories(): HasMany
    {
        return $this->hasMany(WorkloadHistory::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(NotificationCustom::class);
    }

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFaculty(): bool
    {
        return $this->role === 'faculty';
    }

    public function isDean(): bool
    {
        return $this->role === 'dean';
    }

    public function isChair(): bool
    {
        return $this->role === 'chair';
    }

    public function hasAdminAccess(): bool
    {
        return in_array($this->role, ['admin', 'dean', 'chair']);
    }

    // Workload calculations
    public function getCurrentWorkload(?Semester $semester = null): array
    {
        $semester = $semester ?? Semester::current();
        
        if (!$semester) {
            return [
                'total_hours' => 0,
                'lecture_hours' => 0,
                'lab_hours' => 0,
                'subjects_count' => 0,
                'sections_count' => 0,
                'status' => 'unknown',
                'status_class' => 'bg-gray-100 text-gray-800',
            ];
        }

        $assignments = $this->teachingAssignments()
            ->where('semester_id', $semester->id)
            ->where('status', 'approved')
            ->with('subject')
            ->get();

        $totalHours = $assignments->sum('hours_per_week');
        $lectureHours = $assignments->sum(fn($a) => $a->subject->lecture_hours ?? 0);
        $labHours = $assignments->sum(fn($a) => $a->subject->lab_hours ?? 0);
        $subjectsCount = $assignments->pluck('subject_id')->unique()->count();
        $sectionsCount = $assignments->pluck('section_id')->unique()->count();

        // Determine status
        $profile = $this->facultyProfile;
        $department = $profile?->department;
        $minHours = $department?->min_hours_per_faculty ?? 12;
        $maxHours = $department?->max_hours_per_faculty ?? 21;

        $status = 'optimal';
        $statusClass = 'bg-green-100 text-green-800';
        
        if ($totalHours < $minHours) {
            $status = 'underload';
            $statusClass = 'bg-blue-100 text-blue-800';
        } elseif ($totalHours > $maxHours) {
            $status = 'overload';
            $statusClass = 'bg-red-100 text-red-800';
        }

        return [
            'total_hours' => $totalHours,
            'lecture_hours' => $lectureHours,
            'lab_hours' => $labHours,
            'subjects_count' => $subjectsCount,
            'sections_count' => $sectionsCount,
            'status' => $status,
            'status_class' => $statusClass,
            'min_hours' => $minHours,
            'max_hours' => $maxHours,
        ];
    }

    public function getWeeklySchedule(?Semester $semester = null): array
    {
        $semester = $semester ?? Semester::current();
        
        if (!$semester) {
            return [];
        }

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $schedule = [];

        foreach ($days as $day) {
            $schedule[$day] = Schedule::whereHas('teachingAssignment', function ($query) use ($semester) {
                $query->where('user_id', $this->id)
                      ->where('semester_id', $semester->id)
                      ->where('status', 'approved');
            })
            ->where('day', $day)
            ->with(['teachingAssignment.subject', 'teachingAssignment.section', 'room'])
            ->orderBy('start_time')
            ->get();
        }

        return $schedule;
    }

    public function getUnreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }

    public function getDepartment(): ?Department
    {
        return $this->facultyProfile?->department;
    }

    // Scopes
    public function scopeFaculty($query)
    {
        return $query->where('role', 'faculty');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->whereHas('facultyProfile', function ($q) {
            $q->where('is_active', true);
        });
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->whereHas('facultyProfile', function ($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        });
    }
}
