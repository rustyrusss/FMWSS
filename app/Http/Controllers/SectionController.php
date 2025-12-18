<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Section::with('department');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('program', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        $sections = $query->orderBy('program')->orderBy('name')->paginate(15)->withQueryString();
        $departments = Department::all();

        return view('sections.index', compact('sections', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('sections.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year_level' => 'required|string',
            'program' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'max_students' => 'required|integer|min:1',
        ]);

        Section::create($validated);

        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully.');
    }

    public function show(Section $section)
    {
        $section->load(['department', 'teachingAssignments.user', 'teachingAssignments.subject']);
        
        return view('sections.show', compact('section'));
    }

    public function edit(Section $section)
    {
        $departments = Department::all();
        return view('sections.edit', compact('section', 'departments'));
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year_level' => 'required|string',
            'program' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'max_students' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $section->update($validated);

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        if ($section->teachingAssignments()->exists()) {
            return back()->with('error', 'Cannot delete section with existing teaching assignments.');
        }

        $section->delete();

        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
