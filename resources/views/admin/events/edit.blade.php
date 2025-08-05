@extends('layouts.admin')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-900">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Edit Event</h2>
            <a href="{{ route('admin.events') }}" class="text-gray-400 hover:text-white">&times;</a>
        </div>
        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="event_name" class="block text-sm font-medium mb-1">Event Name</label>
                    <input id="event_name" type="text" name="name" value="{{ old('name', $event->name) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                </div>
                <div>
                    <label for="event_price" class="block text-sm font-medium mb-1">Price</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-400">Rp</span>
                        <input id="event_price" type="number" name="price" value="{{ old('price', $event->price) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 pl-10 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    </div>
                </div>
            </div>
            <div>
                <label for="event_description" class="block text-sm font-medium mb-1">Description</label>
                <textarea id="event_description" name="description" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" rows="3">{{ old('description', $event->description) }}</textarea>
            </div>
            <div>
                <label for="event_image" class="block text-sm font-medium mb-1">Image</label>
                <input id="event_image" type="file" name="image" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*">
                @if($event->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $event->image) }}" alt="Current Image" class="object-contain w-full h-auto bg-white rounded">
                        <p class="text-xs text-gray-400 mt-1">Current image</p>
                    </div>
                @endif
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <a href="{{ route('admin.events') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
