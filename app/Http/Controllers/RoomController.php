<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('building', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('is_available', $request->status === 'available');
        }

        $rooms = $query->orderBy('building')->orderBy('name')->paginate(15)->withQueryString();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'type' => 'required|in:lecture,laboratory,both',
            'capacity' => 'required|integer|min:1',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function show(Room $room)
    {
        // Get room schedule for the current week
        $schedules = $room->schedules()
            ->whereHas('teachingAssignment', fn($q) => $q->where('status', 'approved'))
            ->with(['teachingAssignment.user', 'teachingAssignment.subject', 'teachingAssignment.section'])
            ->get()
            ->groupBy('day');

        return view('rooms.show', compact('room', 'schedules'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'type' => 'required|in:lecture,laboratory,both',
            'capacity' => 'required|integer|min:1',
            'is_available' => 'boolean',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        if ($room->schedules()->exists()) {
            return back()->with('error', 'Cannot delete room with existing schedules.');
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    public function availability(Request $request, Room $room)
    {
        $day = $request->get('day', 'monday');
        
        $schedules = $room->schedules()
            ->whereHas('teachingAssignment', fn($q) => $q->where('status', 'approved'))
            ->where('day', $day)
            ->with(['teachingAssignment.user', 'teachingAssignment.subject'])
            ->orderBy('start_time')
            ->get();

        return response()->json($schedules);
    }
}
