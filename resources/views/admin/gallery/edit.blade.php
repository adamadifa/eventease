@extends('layouts.admin')
@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-900">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-blue-100">Edit Media</h2>
            <a href="{{ route('admin.gallery.index') }}" class="text-gray-400 hover:text-white">&times;</a>
        </div>
        <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4" id="galleryEditForm">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-blue-100">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $gallery->title) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label for="type" class="block text-sm font-medium mb-1 text-blue-100">Type</label>
                <select id="type" name="type" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <option value="image" @if(old('type', $gallery->type)==='image') selected @endif>Image</option>
                    <option value="video" @if(old('type', $gallery->type)==='video') selected @endif>Video</option>
                </select>
            </div>
            <div>
                <label for="file_path" class="block text-sm font-medium mb-1 text-blue-100">File</label>
                <input id="file_path" type="file" name="file_path" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" accept="image/*,video/*" onchange="previewMediaEdit(event)">
                <div id="mediaEditPreview" class="mt-2">
                    @if($gallery->type === 'image')
                        <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="Current Media" class="h-32 mt-2 rounded shadow">
                    @elseif($gallery->type === 'video')
                        <video src="{{ asset('storage/' . $gallery->file_path) }}" controls class="h-32 mt-2 rounded shadow"></video>
                    @endif
                </div>
            </div>
            <div>
                <label for="event_date" class="block text-sm font-medium mb-1 text-blue-100">Event Date</label>
                <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $gallery->event_date) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label for="category" class="block text-sm font-medium mb-1 text-blue-100">Category</label>
                <input id="category" type="text" name="category" value="{{ old('category', $gallery->category) }}" class="w-full bg-gray-700 text-white rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="e.g. meeting, wedding">
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 bg-gray-600 rounded text-white">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Update</button>
            </div>
        </form>
    </div>
</div>
<script>
function previewMediaEdit(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('mediaEditPreview');
    preview.innerHTML = '';
    if (!file) return;
    if (file.type.startsWith('image/')) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'h-32 mt-2 rounded shadow';
        preview.appendChild(img);
    } else if (file.type.startsWith('video/')) {
        const video = document.createElement('video');
        video.src = URL.createObjectURL(file);
        video.className = 'h-32 mt-2 rounded shadow';
        video.controls = true;
        preview.appendChild(video);
    }
}
</script>
@endsection
