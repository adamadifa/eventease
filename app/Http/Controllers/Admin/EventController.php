<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::withCount('reservations');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        switch ($request->input('sort')) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $events = $query->paginate(12)->appends($request->all());
        return view('admin.events', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
            'capacity' => 'nullable|integer|min:0',
            'inclusions' => 'nullable|string',
            'addons' => 'nullable|string',
            'terms' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
        ]);

        // Set default value for is_active if not provided
        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('event_images', 'public');
        }

        Event::create($validated);

        return redirect()->route('admin.events')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
            'capacity' => 'nullable|integer|min:0',
            'inclusions' => 'nullable|string',
            'addons' => 'nullable|string',
            'terms' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
        ]);

        // Set default value for is_active if not provided
        if (!isset($validated['is_active']) && $request->has('is_active')) {
            $validated['is_active'] = false;
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }

            $validated['image'] = $request->file('image')->store('event_images', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.events')->with('success', 'Event updated successfully.');
    }

    public function show(Event $event)
    {
        $event->load('reservations.guest');
        return view('admin.events.show', compact('event'));
    }

    public function destroy(Event $event)
    {
        // Cek hanya reservasi dengan status confirmed atau tentative
        $activeReservationCount = \App\Models\Reservation::where('event_id', $event->id)
            ->whereIn('status', ['confirmed', 'tentative'])
            ->count();

        if ($activeReservationCount > 0) {
            return redirect()->route('admin.events')->with('error', 'Cannot delete event with confirmed or tentative reservations.');
        }

        // Delete image if exists
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Event deleted successfully.');
    }

    public function toggleStatus(Event $event)
    {
        $event->is_active = !$event->is_active;
        $event->save();

        $status = $event->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.events')->with('success', "Event {$status} successfully.");
    }
}
