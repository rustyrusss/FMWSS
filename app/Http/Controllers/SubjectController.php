<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with('department');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $subjects = $query->orderBy('code')->paginate(15)->withQueryString();
        $departments = Department::all();

        return view('subjects.index', compact('subjects', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        $colors = [
            '#3B82F6' => 'Blue',
            '#10B981' => 'Green',
            '#F59E0B' => 'Yellow',
            '#EF4444' => 'Red',
            '#8B5CF6' => 'Purple',
            '#EC4899' => 'Pink',
            '#06B6D4' => 'Cyan',
            '#F97316' => 'Orange',
        ];
        return view('subjects.create', compact('departments', 'colors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:subjects,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'lecture_hours' => 'required|integer|min:0',
            'lab_hours' => 'required|integer|min:0',
            'units' => 'required|integer|min:1',
            'type' => 'required|in:lecture,laboratory,lecture-lab',
            'color' => 'required|string',
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function show(Subject $subject)
    {
        $subject->load(['department', 'teachingAssignments.user', 'teachingAssignments.section']);
        
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $departments = Department::all();
        $colors = [
            '#3B82F6' => 'Blue',
            '#10B981' => 'Green',
            '#F59E0B' => 'Yellow',
            '#EF4444' => 'Red',
            '#8B5CF6' => 'Purple',
            '#EC4899' => 'Pink',
            '#06B6D4' => 'Cyan',
            '#F97316' => 'Orange',
        ];
        return view('subjects.edit', compact('subject', 'departments', 'colors'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', Rule::unique('subjects')->ignore($subject->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'lecture_hours' => 'required|integer|min:0',
            'lab_hours' => 'required|integer|min:0',
            'units' => 'required|integer|min:1',
            'type' => 'required|in:lecture,laboratory,lecture-lab',
            'color' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        // Check if subject has active assignments
        if ($subject->teachingAssignments()->exists()) {
            return back()->with('error', 'Cannot delete subject with existing teaching assignments.');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}
