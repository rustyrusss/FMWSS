<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\WorkloadHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeachingAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $currentSemester = Semester::current();
        $selectedSemester = $request->filled('semester') 
            ? Semester::find($request->semester) 
            : $currentSemester;

        $query = TeachingAssignment::with(['user', 'subject', 'section', 'room', 'schedules']);

        if ($selectedSemester) {
            $query->where('semester_id', $selectedSemester->id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('subject', fn($q2) => $q2->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                  ->orWhereHas('section', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter by faculty
        if ($request->filled('faculty')) {
            $query->where('user_id', $request->faculty);
        }

        // Filter by subject
        if ($request->filled('subject')) {
            $query->where('subject_id', $request->subject);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assignments = $query->latest()->paginate(15)->withQueryString();
        $semesters = Semester::with('academicYear')->latest()->get();
        $facultyList = User::faculty()->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('code')->get();

        return view('assignments.index', compact(
            'assignments',
            'semesters',
            'selectedSemester',
            'facultyList',
            'subjects'
        ));
    }

    public function create()
    {
        $currentSemester = Semester::current();
        $semesters = Semester::with('academicYear')->latest()->get();
        $facultyList = User::faculty()->with('facultyProfile.department')->orderBy('name')->get();
        $subjects = Subject::active()->with('department')->orderBy('code')->get();
        $sections = Section::active()->orderBy('name')->get();
        $rooms = Room::available()->orderBy('name')->get();

        return view('assignments.create', compact(
            'currentSemester',
            'semesters',
            'facultyList',
            'subjects',
            'sections',
            'rooms'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'section_id' => 'required|exists:sections,id',
            'semester_id' => 'required|exists:semesters,id',
            'room_id' => 'nullable|exists:rooms,id',
            'hours_per_week' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'schedules' => 'required|array|min:1',
            'schedules.*.day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'schedules.*.start_time' => 'required|date_format:H:i',
            'schedules.*.end_time' => 'required|date_format:H:i|after:schedules.*.start_time',
            'schedules.*.room_id' => 'nullable|exists:rooms,id',
        ]);

        // Check for conflicts
        foreach ($validated['schedules'] as $schedule) {
            // Faculty conflict
            if (Schedule::checkFacultyConflict(
                $validated['user_id'],
                $schedule['day'],
                $schedule['start_time'],
                $schedule['end_time']
            )) {
                return back()->withInput()->with('error', 'Schedule conflict detected for the faculty member.');
            }

            // Room conflict
            $roomId = $schedule['room_id'] ?? $validated['room_id'];
            if ($roomId && Schedule::checkRoomConflict(
                $roomId,
                $schedule['day'],
                $schedule['start_time'],
                $schedule['end_time']
            )) {
                return back()->withInput()->with('error', 'Room is not available at the selected time.');
            }
        }

        DB::transaction(function () use ($validated) {
            $assignment = TeachingAssignment::create([
                'user_id' => $validated['user_id'],
                'subject_id' => $validated['subject_id'],
                'section_id' => $validated['section_id'],
                'semester_id' => $validated['semester_id'],
                'room_id' => $validated['room_id'],
                'hours_per_week' => $validated['hours_per_week'],
                'notes' => $validated['notes'],
                'status' => 'approved',
            ]);

            foreach ($validated['schedules'] as $schedule) {
                Schedule::create([
                    'teaching_assignment_id' => $assignment->id,
                    'room_id' => $schedule['room_id'] ?? $validated['room_id'],
                    'day' => $schedule['day'],
                    'start_time' => $schedule['start_time'],
                    'end_time' => $schedule['end_time'],
                ]);
            }

            // Update workload history
            $user = User::find($validated['user_id']);
            $semester = Semester::find($validated['semester_id']);
            WorkloadHistory::recordForFaculty($user, $semester);
        });

        return redirect()->route('assignments.index')
            ->with('success', 'Teaching assignment created successfully.');
    }

    public function show(TeachingAssignment $assignment)
    {
        $assignment->load(['user.facultyProfile.department', 'subject', 'section', 'room', 'semester.academicYear', 'schedules.room']);
        
        return view('assignments.show', compact('assignment'));
    }

    public function edit(TeachingAssignment $assignment)
    {
        $assignment->load('schedules');
        $semesters = Semester::with('academicYear')->latest()->get();
        $facultyList = User::faculty()->with('facultyProfile.department')->orderBy('name')->get();
        $subjects = Subject::active()->with('department')->orderBy('code')->get();
        $sections = Section::active()->orderBy('name')->get();
        $rooms = Room::available()->orderBy('name')->get();

        return view('assignments.edit', compact(
            'assignment',
            'semesters',
            'facultyList',
            'subjects',
            'sections',
            'rooms'
        ));
    }

    public function update(Request $request, TeachingAssignment $assignment)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'section_id' => 'required|exists:sections,id',
            'semester_id' => 'required|exists:semesters,id',
            'room_id' => 'nullable|exists:rooms,id',
            'hours_per_week' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
            'schedules' => 'required|array|min:1',
            'schedules.*.day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'schedules.*.start_time' => 'required|date_format:H:i',
            'schedules.*.end_time' => 'required|date_format:H:i|after:schedules.*.start_time',
            'schedules.*.room_id' => 'nullable|exists:rooms,id',
        ]);

        // Check for conflicts (excluding current assignment's schedules)
        $existingScheduleIds = $assignment->schedules->pluck('id')->toArray();
        foreach ($validated['schedules'] as $schedule) {
            // Faculty conflict
            foreach ($existingScheduleIds as $excludeId) {
                if (Schedule::checkFacultyConflict(
                    $validated['user_id'],
                    $schedule['day'],
                    $schedule['start_time'],
                    $schedule['end_time'],
                    $excludeId
                )) {
                    return back()->withInput()->with('error', 'Schedule conflict detected for the faculty member.');
                }
            }
        }

        DB::transaction(function () use ($validated, $assignment) {
            $assignment->update([
                'user_id' => $validated['user_id'],
                'subject_id' => $validated['subject_id'],
                'section_id' => $validated['section_id'],
                'semester_id' => $validated['semester_id'],
                'room_id' => $validated['room_id'],
                'hours_per_week' => $validated['hours_per_week'],
                'notes' => $validated['notes'],
                'status' => $validated['status'],
            ]);

            // Delete existing schedules and recreate
            $assignment->schedules()->delete();

            foreach ($validated['schedules'] as $schedule) {
                Schedule::create([
                    'teaching_assignment_id' => $assignment->id,
                    'room_id' => $schedule['room_id'] ?? $validated['room_id'],
                    'day' => $schedule['day'],
                    'start_time' => $schedule['start_time'],
                    'end_time' => $schedule['end_time'],
                ]);
            }

            // Update workload history
            $user = User::find($validated['user_id']);
            $semester = Semester::find($validated['semester_id']);
            WorkloadHistory::recordForFaculty($user, $semester);
        });

        return redirect()->route('assignments.show', $assignment)
            ->with('success', 'Teaching assignment updated successfully.');
    }

    public function destroy(TeachingAssignment $assignment)
    {
        $userId = $assignment->user_id;
        $semesterId = $assignment->semester_id;

        $assignment->delete();

        // Update workload history
        $user = User::find($userId);
        $semester = Semester::find($semesterId);
        if ($user && $semester) {
            WorkloadHistory::recordForFaculty($user, $semester);
        }

        return redirect()->route('assignments.index')
            ->with('success', 'Teaching assignment deleted successfully.');
    }

    public function checkConflicts(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'room_id' => 'nullable|exists:rooms,id',
            'exclude_id' => 'nullable|exists:schedules,id',
        ]);

        $conflicts = [];

        // Check faculty conflict
        if (Schedule::checkFacultyConflict(
            $request->user_id,
            $request->day,
            $request->start_time,
            $request->end_time,
            $request->exclude_id
        )) {
            $conflicts[] = 'Faculty has another class at this time';
        }

        // Check room conflict
        if ($request->room_id && Schedule::checkRoomConflict(
            $request->room_id,
            $request->day,
            $request->start_time,
            $request->end_time,
            $request->exclude_id
        )) {
            $conflicts[] = 'Room is not available at this time';
        }

        return response()->json([
            'has_conflicts' => count($conflicts) > 0,
            'conflicts' => $conflicts,
        ]);
    }
}
