<?php
// app/Http/Controllers/HostelBlockController.php

namespace App\Http\Controllers;

use App\Models\HostelBlock;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HostelBlockController extends Controller
{
    public function index(): View
    {
        $blocks = HostelBlock::withCount('rooms')
                             ->with('rooms')
                             ->paginate(10);
        return view('blocks.index', compact('blocks'));
    }

    public function create(): View
    {
        return view('blocks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'block_name'  => 'required|string|max:100|unique:hostel_blocks',
            'description' => 'nullable|string',
        ]);

        HostelBlock::create($request->only('block_name', 'description'));

        return redirect()->route('blocks.index')->with('success', 'Block created successfully.');
    }

    public function show(HostelBlock $block): View
    {
        $block->load('rooms.roomAllocations.student');
        return view('blocks.show', compact('block'));
    }

    public function edit(HostelBlock $block): View
    {
        return view('blocks.edit', compact('block'));
    }

    public function update(Request $request, HostelBlock $block): RedirectResponse
    {
        $request->validate([
            'block_name'  => 'required|string|max:100|unique:hostel_blocks,block_name,' . $block->id,
            'description' => 'nullable|string',
        ]);

        $block->update($request->only('block_name', 'description'));

        return redirect()->route('blocks.index')->with('success', 'Block updated.');
    }

    public function destroy(HostelBlock $block): RedirectResponse
    {
        $block->delete();
        return redirect()->route('blocks.index')->with('success', 'Block deleted.');
    }
}