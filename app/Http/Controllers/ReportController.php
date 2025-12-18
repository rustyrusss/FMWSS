<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Semester;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Export faculty workload report as PDF
     * Faculty can export their own report, admins can export any
     */
    public function exportFacultyPdf(User $faculty)
    {
        $user = auth()->user();
        
        // Authorization: Faculty can only export their own report
        if ($user->role === 'faculty' && $user->id !== $faculty->id) {
            abort(403, 'You can only export your own workload report.');
        }
        
        $profile = $faculty->facultyProfile;
        $department = $profile?->department;
        
        // Get current semester
        $currentSemester = Semester::where('is_current', true)->first();
        
        // Calculate current workload
        $currentLoad = $faculty->teachingAssignments()
            ->whereHas('semester', function($q) {
                $q->where('is_current', true);
            })->sum('hours_per_week');
        
        $minHours = $department?->min_hours_per_faculty ?? 12;
        $maxHours = $department?->max_hours_per_faculty ?? 21;
        
        // Determine status
        if ($currentLoad < $minHours) {
            $status = 'Underload';
        } elseif ($currentLoad > $maxHours) {
            $status = 'Overload';
        } else {
            $status = 'Optimal';
        }
        
        // Get current semester assignments
        $assignments = $faculty->teachingAssignments()
            ->with(['subject', 'section', 'room', 'schedules'])
            ->whereHas('semester', function($q) {
                $q->where('is_current', true);
            })->get();
        
        // Handle specializations
        $specializations = [];
        if ($profile?->specializations) {
            if (is_array($profile->specializations)) {
                $specializations = $profile->specializations;
            } elseif (is_string($profile->specializations)) {
                $decoded = json_decode($profile->specializations, true);
                if (is_array($decoded)) {
                    $specializations = $decoded;
                } else {
                    $specializations = array_map('trim', explode(',', $profile->specializations));
                }
            }
        }
        
        $data = [
            'faculty' => $faculty,
            'profile' => $profile,
            'department' => $department,
            'currentSemester' => $currentSemester,
            'currentLoad' => $currentLoad,
            'minHours' => $minHours,
            'maxHours' => $maxHours,
            'status' => $status,
            'assignments' => $assignments,
            'specializations' => $specializations,
            'generatedAt' => now(),
        ];
        
        $pdf = Pdf::loadView('reports.faculty-workload', $data);
        $pdf->setPaper('a4', 'portrait');
        
        $filename = 'workload-report-' . str_replace(' ', '-', strtolower($faculty->name)) . '-' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
    
    /**
     * Export all faculty workload summary as PDF (Admin only)
     */
    public function exportAllFacultyPdf(Request $request)
    {
        $departmentId = $request->get('department_id');
        
        $query = User::whereHas('facultyProfile')
            ->with(['facultyProfile.department']);
        
        if ($departmentId) {
            $query->whereHas('facultyProfile', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }
        
        $facultyMembers = $query->get()->map(function($faculty) {
            $profile = $faculty->facultyProfile;
            $department = $profile?->department;
            
            $currentLoad = $faculty->teachingAssignments()
                ->whereHas('semester', function($q) {
                    $q->where('is_current', true);
                })->sum('hours_per_week');
            
            $minHours = $department?->min_hours_per_faculty ?? 12;
            $maxHours = $department?->max_hours_per_faculty ?? 21;
            
            if ($currentLoad < $minHours) {
                $status = 'Underload';
            } elseif ($currentLoad > $maxHours) {
                $status = 'Overload';
            } else {
                $status = 'Optimal';
            }
            
            return [
                'faculty' => $faculty,
                'profile' => $profile,
                'department' => $department,
                'currentLoad' => $currentLoad,
                'minHours' => $minHours,
                'maxHours' => $maxHours,
                'status' => $status,
            ];
        });
        
        $currentSemester = Semester::where('is_current', true)->first();
        $department = $departmentId ? Department::find($departmentId) : null;
        
        $data = [
            'facultyMembers' => $facultyMembers,
            'currentSemester' => $currentSemester,
            'department' => $department,
            'generatedAt' => now(),
        ];
        
        $pdf = Pdf::loadView('reports.faculty-summary', $data);
        $pdf->setPaper('a4', 'landscape');
        
        $filename = 'faculty-workload-summary-' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}