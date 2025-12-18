<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\WorkloadAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentSemester = Semester::current();

        if ($user->hasAdminAccess()) {
            return $this->adminDashboard($user, $currentSemester);
        }

        return $this->facultyDashboard($user, $currentSemester);
    }

    protected function adminDashboard(User $user, ?Semester $currentSemester)
    {
        // Statistics
        $stats = [
            'total_faculty' => User::faculty()->count(),
            'total_subjects' => Subject::active()->count(),
            'total_departments' => Department::count(),
            'pending_requests' => WorkloadAdjustment::pending()->count(),
        ];

        // Workload distribution
        $workloadDistribution = [
            'optimal' => 0,
            'underload' => 0,
            'overload' => 0,
        ];

        if ($currentSemester) {
            $facultyMembers = User::faculty()->with('facultyProfile.department')->get();
            foreach ($facultyMembers as $faculty) {
                $workload = $faculty->getCurrentWorkload($currentSemester);
                $workloadDistribution[$workload['status']]++;
            }
        }

        // Recent adjustment requests
        $recentRequests = WorkloadAdjustment::with(['user', 'semester'])
            ->latest()
            ->take(5)
            ->get();

        // Department statistics
        $departmentStats = Department::withCount(['facultyProfiles', 'subjects'])
            ->get()
            ->map(function ($dept) use ($currentSemester) {
                $dept->average_workload = $dept->getAverageWorkloadAttribute();
                return $dept;
            });

        return view('dashboard.admin', compact(
            'stats',
            'workloadDistribution',
            'recentRequests',
            'departmentStats',
            'currentSemester'
        ));
    }

    protected function facultyDashboard(User $user, ?Semester $currentSemester)
    {
        // Current workload
        $workload = $user->getCurrentWorkload($currentSemester);

        // Weekly schedule
        $weeklySchedule = $user->getWeeklySchedule($currentSemester);

        // Current teaching assignments
        $assignments = [];
        if ($currentSemester) {
            $assignments = $user->teachingAssignments()
                ->where('semester_id', $currentSemester->id)
                ->where('status', 'approved')
                ->with(['subject', 'section', 'room', 'schedules'])
                ->get();
        }

        // Recent notifications
        $notifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

        // Workload history (last 4 semesters)
        $workloadHistory = $user->workloadHistories()
            ->with('semester.academicYear')
            ->latest('recorded_at')
            ->take(8)
            ->get()
            ->reverse();

        // Pending requests
        $pendingRequests = $user->workloadAdjustments()
            ->where('status', 'pending')
            ->with('semester')
            ->get();

        return view('dashboard.faculty', compact(
            'workload',
            'weeklySchedule',
            'assignments',
            'notifications',
            'workloadHistory',
            'pendingRequests',
            'currentSemester'
        ));
    }
}
