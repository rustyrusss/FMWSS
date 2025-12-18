<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\FacultyProfile;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    public function index(Request $request)
    {
        $query = User::faculty()
            ->with(['facultyProfile.department']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('facultyProfile', function ($q2) use ($search) {
                      $q2->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->whereHas('facultyProfile', function ($q) use ($request) {
                $q->where('department_id', $request->department);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereHas('facultyProfile', fn($q) => $q->where('is_active', true));
            } else {
                $query->whereHas('facultyProfile', fn($q) => $q->where('is_active', false));
            }
        }

        $faculty = $query->paginate(15)->withQueryString();
        $departments = Department::all();
        $currentSemester = Semester::current();

        // Add workload info to each faculty
        $faculty->getCollection()->transform(function ($user) use ($currentSemester) {
            $user->workload = $user->getCurrentWorkload($currentSemester);
            return $user;
        });

        return view('faculty.index', compact('faculty', 'departments', 'currentSemester'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('faculty.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'employee_id' => 'required|string|unique:faculty_profiles,employee_id',
            'department_id' => 'nullable|exists:departments,id',
            'position' => 'required|string|max:255',
            'employment_type' => 'required|in:full-time,part-time,contractual',
            'phone' => 'nullable|string|max:20',
            'specializations' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'faculty',
        ]);

        FacultyProfile::create([
            'user_id' => $user->id,
            'employee_id' => $validated['employee_id'],
            'department_id' => $validated['department_id'],
            'position' => $validated['position'],
            'employment_type' => $validated['employment_type'],
            'phone' => $validated['phone'],
            'specializations' => $validated['specializations'] ? explode(',', $validated['specializations']) : null,
            'hire_date' => $validated['hire_date'],
        ]);

        return redirect()->route('faculty.index')
            ->with('success', 'Faculty member created successfully.');
    }

    public function show(User $faculty)
    {
        $faculty->load(['facultyProfile.department']);
        $currentSemester = Semester::current();
        
        $workload = $faculty->getCurrentWorkload($currentSemester);
        $weeklySchedule = $faculty->getWeeklySchedule($currentSemester);
        
        $assignments = [];
        if ($currentSemester) {
            $assignments = $faculty->teachingAssignments()
                ->where('semester_id', $currentSemester->id)
                ->with(['subject', 'section', 'room', 'schedules'])
                ->get();
        }

        $workloadHistory = $faculty->workloadHistories()
            ->with('semester.academicYear')
            ->latest('recorded_at')
            ->take(8)
            ->get();

        return view('faculty.show', compact(
            'faculty',
            'workload',
            'weeklySchedule',
            'assignments',
            'workloadHistory',
            'currentSemester'
        ));
    }

    public function edit(User $faculty)
    {
        $faculty->load('facultyProfile');
        $departments = Department::all();
        return view('faculty.edit', compact('faculty', 'departments'));
    }

    public function update(Request $request, User $faculty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($faculty->id)],
            'password' => 'nullable|min:8|confirmed',
            'employee_id' => ['required', 'string', Rule::unique('faculty_profiles')->ignore($faculty->facultyProfile->id)],
            'department_id' => 'nullable|exists:departments,id',
            'position' => 'required|string|max:255',
            'employment_type' => 'required|in:full-time,part-time,contractual',
            'phone' => 'nullable|string|max:20',
            'specializations' => 'nullable|string',
            'hire_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $faculty->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $faculty->password,
        ]);

        $faculty->facultyProfile->update([
            'employee_id' => $validated['employee_id'],
            'department_id' => $validated['department_id'],
            'position' => $validated['position'],
            'employment_type' => $validated['employment_type'],
            'phone' => $validated['phone'],
            'specializations' => $validated['specializations'] ? explode(',', $validated['specializations']) : null,
            'hire_date' => $validated['hire_date'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('faculty.show', $faculty)
            ->with('success', 'Faculty member updated successfully.');
    }

    public function destroy(User $faculty)
    {
        $faculty->delete();
        
        return redirect()->route('faculty.index')
            ->with('success', 'Faculty member deleted successfully.');
    }
}
