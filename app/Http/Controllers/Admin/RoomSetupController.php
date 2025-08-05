<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomSetup;

class RoomSetupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Room $room)
    {
        $setups = $room->setups()->get();
        return view('admin.rooms.setups.index', compact('room', 'setups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'setup_type' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        $room->setups()->create($validated);
        return redirect()->route('rooms.setups.index', $room->id)->with('success', 'Setup added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room, RoomSetup $setup)
    {
        $setup->delete();
        return redirect()->route('rooms.setups.index', $room->id)->with('success', 'Setup deleted!');
    }
}
