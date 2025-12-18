<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'name',
        'start_date',
        'end_date',
        'is_current',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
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

    public static function current(): ?self
    {
        return self::where('is_current', true)->first();
    }

    public function setCurrent(): void
    {
        self::where('is_current', true)->update(['is_current' => false]);
        $this->update(['is_current' => true]);
    }

    public function getFullNameAttribute(): string
    {
        return $this->name . ' - ' . $this->academicYear->name;
    }
}
