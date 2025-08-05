@extends('layouts.admin')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-900">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Edit Venue</h2>
            <a href="{{ route('admin.rooms.index') }}" class="text-gray-400 hover:text-white">&times;</a>
        </div>
        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="room_name" class="block text-sm font-medium mb-1">Venue Name</label>
                <input id="room_name" type="text" name="name" value="{{ old('name', $room->name) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label for="room_capacity" class="block text-sm font-medium mb-1">Capacity</label>
                <input id="room_capacity" type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label for="room_description" class="block text-sm font-medium mb-1">Description</label>
                <textarea id="room_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="6">{{ old('description', $room->description) }}</textarea>
            </div>
            <div>
                <label for="room_image" class="block text-sm font-medium mb-1">Image</label>
                <input id="room_image" type="file" name="image" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*">
                @if($room->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $room->image) }}" alt="Current Image" class="h-24 rounded object-contain w-full bg-white">
                        <p class="text-xs text-gray-400 mt-1">Current image</p>
                    </div>
                @endif
            </div>
            <div class="flex items-center mb-4">
                <input id="is_available" type="checkbox" name="is_available" value="1" class="mr-2" {{ old('is_available', $room->is_available) ? 'checked' : '' }}>
                <label for="is_available" class="text-sm">Available</label>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <a href="{{ route('admin.rooms.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('room_description', {
        removeButtons: 'PasteFromWord'
    });
</script>
@endpush
