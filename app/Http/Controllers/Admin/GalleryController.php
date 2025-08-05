<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(20);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'type' => 'required|in:image,video',
            'file_path' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,avi,mov,webm|max:20480',
            'event_date' => 'nullable|date',
            'category' => 'nullable',
        ]);
        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('gallery', 'public');
        }
        Gallery::create($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item added!');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'type' => 'required|in:image,video',
            'file_path' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4,avi,mov,webm|max:20480',
            'event_date' => 'nullable|date',
            'category' => 'nullable',
        ]);
        if ($request->hasFile('file_path')) {
            // Hapus file lama jika ada
            if ($gallery->file_path && \Storage::disk('public')->exists($gallery->file_path)) {
                \Storage::disk('public')->delete($gallery->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('gallery', 'public');
        } else {
            $data['file_path'] = $gallery->file_path;
        }
        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated!');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted!');
    }
}
