<?php
// app/Http/Controllers/RoomController.php

namespace App\Http\Controllers;

use App\Models\HostelBlock;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::with('hostelBlock')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->block_id, fn($q) => $q->where('hostel_block_id', $request->block_id))
            ->paginate(10)
            ->withQueryString();

        $blocks = HostelBlock::orderBy('block_name')->get();

        return view('rooms.index', compact('rooms', 'blocks'));
    }

    public function create(): View
    {
        $blocks = HostelBlock::orderBy('block_name')->get();
        return view('rooms.create', compact('blocks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'hostel_block_id' => 'required|exists:hostel_blocks,id',
            'room_number'     => 'required|string|max:20',
            'capacity'        => 'required|integer|min:1|max:10',
            'status'          => 'required|in:available,full,maintenance',
        ]);

        // Check uniqueness within block
        $exists = Room::where('hostel_block_id', $request->hostel_block_id)
                      ->where('room_number', $request->room_number)
                      ->exists();
        if ($exists) {
            return back()->withErrors(['room_number' => 'Room number already exists in this block.'])->withInput();
        }

        Room::create($request->all());

        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function show(Room $room): View
    {
        $room->load(['hostelBlock', 'activeAllocations.student']);
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $blocks = HostelBlock::orderBy('block_name')->get();
        $room->load('hostelBlock');
        return view('rooms.edit', compact('room', 'blocks'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $request->validate([
            'hostel_block_id' => 'required|exists:hostel_blocks,id',
            'room_number'     => 'required|string|max:20',
            'capacity'        => 'required|integer|min:1|max:10',
            'status'          => 'required|in:available,full,maintenance',
        ]);

        $room->update($request->all());

        return redirect()->route('rooms.index')->with('success', 'Room updated.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted.');
    }
}