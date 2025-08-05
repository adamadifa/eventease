<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;
use App\Models\RoomImage;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::withCount('reservations')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.rooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'capacity' => 'required|integer|min:1',
                'price_per_hour' => 'nullable|numeric|min:0',
                'images.*' => 'nullable|image|max:4096',
                'is_available' => 'sometimes|boolean'
            ]);

            if (!isset($validated['is_available'])) {
                $validated['is_available'] = true;
            }

            $room = Room::create($validated);

            // Simpan multiple images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('room_images', 'public');
                    RoomImage::create([
                        'room_id' => $room->id,
                        'image_path' => $path,
                    ]);
                }
            }

            return redirect()->route('admin.rooms.index', ['created' => 'true'])->with('success', 'Venue "' . $room->name . '" created successfully! 🎉');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Please check the form and try again.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating venue: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to create venue. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        $room->load('reservations.guest');
        return view('admin.rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        try {
            // Debug: Log semua request data
            \Illuminate\Support\Facades\Log::info('Update room request started for room ID: ' . $room->id);
            \Illuminate\Support\Facades\Log::info('Request method: ' . $request->method());
            \Illuminate\Support\Facades\Log::info('Request URL: ' . $request->url());
            \Illuminate\Support\Facades\Log::info('Request headers: ' . json_encode($request->headers->all()));

            // Log individual fields
            \Illuminate\Support\Facades\Log::info('Name: ' . $request->input('name'));
            \Illuminate\Support\Facades\Log::info('Capacity: ' . $request->input('capacity'));
            \Illuminate\Support\Facades\Log::info('Description length: ' . strlen($request->input('description', '')));
            \Illuminate\Support\Facades\Log::info('Is available: ' . ($request->has('is_available') ? 'true' : 'false'));
            \Illuminate\Support\Facades\Log::info('Delete images: ' . $request->input('delete_images'));
            \Illuminate\Support\Facades\Log::info('All request data: ' . json_encode($request->all()));

            try {
                $validated = $request->validate([
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string',
                    'capacity' => 'required|integer|min:1',
                    'price_per_hour' => 'nullable|numeric|min:0',
                    'images.*' => 'nullable|image|max:4096',
                    'is_available' => 'sometimes|boolean',
                    'delete_images' => 'nullable|string',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                \Illuminate\Support\Facades\Log::error('Validation failed: ' . json_encode($e->errors()));
                throw $e;
            }

            // Handle is_available checkbox
            if ($request->has('is_available')) {
                $validated['is_available'] = true;
                \Illuminate\Support\Facades\Log::info('Is available set to true');
            } else {
                $validated['is_available'] = false;
                \Illuminate\Support\Facades\Log::info('Is available set to false');
            }

            // Update room data
            $room->update($validated);

            // Debug: Log data setelah update
            \Illuminate\Support\Facades\Log::info('Room updated successfully. New data:', $room->fresh()->toArray());
            \Illuminate\Support\Facades\Log::info('Updated room name: ' . $room->name);
            \Illuminate\Support\Facades\Log::info('Updated room capacity: ' . $room->capacity);
            \Illuminate\Support\Facades\Log::info('Updated room description length: ' . strlen($room->description));

            // Hapus gambar yang dihapus user
            if ($request->filled('delete_images')) {
                $deleteIds = explode(',', $request->delete_images);
                $deleteIds = array_filter($deleteIds, function ($id) {
                    return is_numeric($id) && $id > 0;
                });

                if (!empty($deleteIds)) {
                    $toDelete = RoomImage::where('room_id', $room->id)->whereIn('id', $deleteIds)->get();
                    foreach ($toDelete as $img) {
                        Storage::disk('public')->delete($img->image_path);
                        $img->delete();
                    }
                }
            }

            // Simpan gambar baru
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $path = $img->store('room_images', 'public');
                    RoomImage::create([
                        'room_id' => $room->id,
                        'image_path' => $path,
                    ]);
                }
            }

            \Illuminate\Support\Facades\Log::info('Update room request completed successfully');

            return redirect()->route('admin.rooms.index', ['updated' => 'true'])->with('success', 'Venue "' . $room->name . '" updated successfully! ✨');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Please check the form and try again.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating venue: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update venue. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        try {
            // Check if room has reservations
            $reservationCount = Reservation::where('room_id', $room->id)->count();

            if ($reservationCount > 0) {
                return redirect()->route('admin.rooms.index')->with('error', 'Cannot delete venue "' . $room->name . '" because it has existing reservations. Mark it as unavailable instead.');
            }

            // Delete associated images
            $roomImages = RoomImage::where('room_id', $room->id)->get();
            foreach ($roomImages as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }

            // Delete image if exists
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }

            $roomName = $room->name;
            $room->delete();

            return redirect()->route('admin.rooms.index', ['deleted' => 'true'])->with('success', 'Venue "' . $roomName . '" deleted successfully! 🗑️');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting venue: ' . $e->getMessage());
            return redirect()->route('admin.rooms.index')->with('error', 'Failed to delete venue. Please try again.');
        }
    }

    /**
     * Toggle room availability status
     */
    public function toggleAvailability(Room $room)
    {
        try {
            $room->is_available = !$room->is_available;
            $room->save();

            $status = $room->is_available ? 'available' : 'unavailable';
            $emoji = $room->is_available ? '✅' : '❌';

            return redirect()->route('admin.rooms.index', ['toggled' => 'true'])->with('success', "Venue \"{$room->name}\" marked as {$status} successfully! {$emoji}");
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error toggling venue availability: ' . $e->getMessage());
            return redirect()->route('admin.rooms.index')->with('error', 'Failed to update venue availability. Please try again.');
        }
    }

    /**
     * Display room availability calendar
     */
    public function calendar(Room $room)
    {
        $reservations = Reservation::where('room_id', $room->id)
            ->where('status', '!=', 'cancelled')
            ->whereDate('reservation_date', '>=', now()->subDays(30))
            ->whereDate('reservation_date', '<=', now()->addDays(60))
            ->with(['event', 'guest'])
            ->get();

        return view('admin.rooms.calendar', compact('room', 'reservations'));
    }

    // AJAX: Get images for a room
    public function images(Room $room)
    {
        $images = $room->images()->get(['id', 'image_path']);
        return response()->json(['images' => $images]);
    }

    // AJAX: Get room data for edit modal
    public function json(Room $room)
    {
        return response()->json([
            'id' => $room->id,
            'name' => $room->name,
            'capacity' => $room->capacity,
            'description' => $room->description,
            'is_available' => $room->is_available,
        ]);
    }
}
