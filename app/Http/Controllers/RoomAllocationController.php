<?php
// app/Http/Controllers/RoomAllocationController.php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomAllocationController extends Controller
{
    public function index(Request $request): View
    {
        $allocations = RoomAllocation::with(['student', 'room.hostelBlock'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('student', fn($s) => $s->where('name', 'like', "%{$request->search}%")
                  ->orWhere('registration_no', 'like', "%{$request->search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('allocations.index', compact('allocations'));
    }

    public function create(): View
    {
        // Students without active allocation
        $students = Student::whereDoesntHave('roomAllocations', fn($q) => $q->where('status', 'active'))
                           ->orderBy('name')
                           ->get();

        $rooms = Room::with('hostelBlock')
                     ->where('status', 'available')
                     ->get();

        return view('allocations.create', compact('students', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id'      => 'required|exists:students,id',
            'room_id'         => 'required|exists:rooms,id',
            'allocation_date' => 'required|date',
            'remarks'         => 'nullable|string',
        ]);

        // Check student doesn't have active allocation
        $existing = RoomAllocation::where('student_id', $request->student_id)
                                  ->where('status', 'active')
                                  ->first();
        if ($existing) {
            return back()->withErrors(['student_id' => 'This student already has an active room allocation.']);
        }

        $room = Room::findOrFail($request->room_id);

        // Check room capacity
        if ($room->occupied_beds >= $room->capacity) {
            return back()->withErrors(['room_id' => 'This room is already full.']);
        }

        RoomAllocation::create($request->only('student_id', 'room_id', 'allocation_date', 'remarks') + ['status' => 'active']);

        // Update room occupied beds
        $room->increment('occupied_beds');
        if ($room->occupied_beds >= $room->capacity) {
            $room->update(['status' => 'full']);
        }

        return redirect()->route('allocations.index')
                         ->with('success', 'Room allocated successfully.');
    }

    public function show(RoomAllocation $allocation): View
    {
        $allocation->load(['student', 'room.hostelBlock']);
        return view('allocations.show', compact('allocation'));
    }

    public function edit(RoomAllocation $allocation): View
    {
        $allocation->load(['student', 'room.hostelBlock']);
        $rooms = Room::with('hostelBlock')->where('status', '!=', 'full')->orWhere('id', $allocation->room_id)->get();
        return view('allocations.edit', compact('allocation', 'rooms'));
    }

    public function update(Request $request, RoomAllocation $allocation): RedirectResponse
{
    $request->validate([
        'status'       => 'required|in:active,vacated,transferred',
        'vacate_date'  => 'nullable|date|after_or_equal:' . $allocation->allocation_date,
        'remarks'      => 'nullable|string',
    ]);

    $oldStatus = $allocation->status;
    $allocation->update($request->only('status', 'vacate_date', 'remarks'));

    if ($oldStatus === 'active' && in_array($request->status, ['vacated', 'transferred'])) {
        $room = $allocation->room()->first();
        $activeCount = $room->roomAllocations()->where('status', 'active')->count();
        $room->update([
            'occupied_beds' => $activeCount,
            'status' => $activeCount >= $room->capacity ? 'full' : 'available',
        ]);
    }

    return redirect()->route('allocations.index')
                     ->with('success', 'Allocation updated successfully.');
}

    public function destroy(RoomAllocation $allocation): RedirectResponse
    {
        if ($allocation->status === 'active') {
            $allocation->room->decrement('occupied_beds');
        }
        $allocation->delete();

        return redirect()->route('allocations.index')
                         ->with('success', 'Allocation removed.');
    }
}