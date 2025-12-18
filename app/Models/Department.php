<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'max_hours_per_faculty',
        'min_hours_per_faculty',
    ];

    public function facultyProfiles(): HasMany
    {
        return $this->hasMany(FacultyProfile::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    public function getFacultyCountAttribute(): int
    {
        return $this->facultyProfiles()->whereHas('user', function ($query) {
            $query->where('role', 'faculty');
        })->count();
    }

    public function getAverageWorkloadAttribute(): float
    {
        $currentSemester = Semester::where('is_current', true)->first();
        
        if (!$currentSemester) {
            return 0;
        }

        $facultyIds = $this->facultyProfiles()->pluck('user_id');
        
        return TeachingAssignment::whereIn('user_id', $facultyIds)
            ->where('semester_id', $currentSemester->id)
            ->where('status', 'approved')
            ->avg('hours_per_week') ?? 0;
    }
}
