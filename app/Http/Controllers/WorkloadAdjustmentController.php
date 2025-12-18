<?php

namespace App\Http\Controllers;

use App\Models\NotificationCustom;
use App\Models\Semester;
use App\Models\User;
use App\Models\WorkloadAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkloadAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = WorkloadAdjustment::with(['user', 'semester.academicYear', 'approver']);

        // If not admin, show only own requests
        if (!$user->hasAdminAccess()) {
            $query->where('user_id', $user->id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by semester
        if ($request->filled('semester')) {
            $query->where('semester_id', $request->semester);
        }

        $adjustments = $query->latest()->paginate(15)->withQueryString();
        $semesters = Semester::with('academicYear')->latest()->get();

        return view('adjustments.index', compact('adjustments', 'semesters'));
    }

    public function create()
    {
        $currentSemester = Semester::current();
        $semesters = Semester::with('academicYear')->latest()->get();
        $user = Auth::user();
        $currentWorkload = $user->getCurrentWorkload($currentSemester);

        return view('adjustments.create', compact('currentSemester', 'semesters', 'currentWorkload'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'type' => 'required|in:increase,decrease,reassign,leave,other',
            'reason' => 'required|string|min:10',
            'requested_hours' => 'nullable|integer|min:1',
        ]);

        $adjustment = WorkloadAdjustment::create([
            'user_id' => Auth::id(),
            'semester_id' => $validated['semester_id'],
            'type' => $validated['type'],
            'reason' => $validated['reason'],
            'requested_hours' => $validated['requested_hours'],
            'status' => 'pending',
        ]);

        // Notify admins
        $admins = User::whereIn('role', ['admin', 'dean', 'chair'])->get();
        foreach ($admins as $admin) {
            NotificationCustom::notify(
                $admin,
                'New Workload Adjustment Request',
                Auth::user()->name . ' has submitted a workload adjustment request.',
                'info',
                route('adjustments.show', $adjustment)
            );
        }

        return redirect()->route('adjustments.index')
            ->with('success', 'Adjustment request submitted successfully.');
    }

    public function show(WorkloadAdjustment $adjustment)
    {
        $user = Auth::user();
        
        // Check authorization
        if (!$user->hasAdminAccess() && $adjustment->user_id !== $user->id) {
            abort(403);
        }

        $adjustment->load(['user.facultyProfile.department', 'semester.academicYear', 'approver']);
        $currentWorkload = $adjustment->user->getCurrentWorkload($adjustment->semester);

        return view('adjustments.show', compact('adjustment', 'currentWorkload'));
    }

    public function approve(Request $request, WorkloadAdjustment $adjustment)
    {
        $user = Auth::user();
        
        if (!$user->hasAdminAccess()) {
            abort(403);
        }

        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);

        $adjustment->approve($user, $request->admin_notes);

        return redirect()->route('adjustments.show', $adjustment)
            ->with('success', 'Request approved successfully.');
    }

    public function reject(Request $request, WorkloadAdjustment $adjustment)
    {
        $user = Auth::user();
        
        if (!$user->hasAdminAccess()) {
            abort(403);
        }

        $request->validate([
            'admin_notes' => 'required|string|min:5',
        ]);

        $adjustment->reject($user, $request->admin_notes);

        return redirect()->route('adjustments.show', $adjustment)
            ->with('success', 'Request rejected.');
    }

    public function destroy(WorkloadAdjustment $adjustment)
    {
        $user = Auth::user();
        
        // Only allow deletion of own pending requests
        if ($adjustment->user_id !== $user->id || $adjustment->status !== 'pending') {
            abort(403);
        }

        $adjustment->delete();

        return redirect()->route('adjustments.index')
            ->with('success', 'Request cancelled successfully.');
    }
}
