<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::withCount(['facultyProfiles', 'subjects', 'sections']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:departments,code',
            'description' => 'nullable|string',
            'max_hours_per_faculty' => 'required|integer|min:1',
            'min_hours_per_faculty' => 'required|integer|min:1|lte:max_hours_per_faculty',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load(['subjects', 'sections']);
        $currentSemester = Semester::current();

        // Get faculty in this department with their workload
        $faculty = User::faculty()
            ->whereHas('facultyProfile', fn($q) => $q->where('department_id', $department->id))
            ->with('facultyProfile')
            ->get()
            ->map(function ($user) use ($currentSemester) {
                $user->workload = $user->getCurrentWorkload($currentSemester);
                return $user;
            });

        // Calculate statistics
        $stats = [
            'total_faculty' => $faculty->count(),
            'optimal' => $faculty->where('workload.status', 'optimal')->count(),
            'underload' => $faculty->where('workload.status', 'underload')->count(),
            'overload' => $faculty->where('workload.status', 'overload')->count(),
            'avg_hours' => $faculty->avg('workload.total_hours') ?? 0,
        ];

        return view('departments.show', compact('department', 'faculty', 'stats', 'currentSemester'));
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', Rule::unique('departments')->ignore($department->id)],
            'description' => 'nullable|string',
            'max_hours_per_faculty' => 'required|integer|min:1',
            'min_hours_per_faculty' => 'required|integer|min:1|lte:max_hours_per_faculty',
        ]);

        $department->update($validated);

        return redirect()->route('departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        // Check if department has faculty or subjects
        if ($department->facultyProfiles()->exists()) {
            return back()->with('error', 'Cannot delete department with assigned faculty members.');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
