@extends('layouts.admin')
@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white pl-64 pt-8">
    <div class="w-full">
        <!-- Header & Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 bg-white/10 backdrop-blur-md rounded-xl p-8 shadow-2xl mx-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Gallery Management</h1>
                <p class="text-cyan-100 font-medium mt-1">Manage all event and venue photos & videos in one place.</p>
                <div class="flex items-center gap-4 flex-wrap mt-4">
                    <span class="inline-block bg-blue-700/80 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">Total: {{ $galleries->count() }} Media</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3 items-center mt-4 lg:mt-0">
                <form method="GET" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or category..." class="bg-gray-700/80 text-white p-3 pl-12 rounded-full w-64 focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" />
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </form>
                <form method="GET">
                    <select name="type" onchange="this.form.submit()" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md">
                        <option value="">All Types</option>
                        <option value="image" @if(request('type')==='image') selected @endif>Images</option>
                        <option value="video" @if(request('type')==='video') selected @endif>Videos</option>
                    </select>
                </form>
                <form method="GET">
                    <select name="category" onchange="this.form.submit()" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md">
                        <option value="">All Categories</option>
                        @foreach($galleries->pluck('category')->unique()->filter()->values() as $cat)
                            <option value="{{ $cat }}" @if(request('category')===$cat) selected @endif>{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('admin.gallery.create') }}" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-full text-white font-semibold shadow-lg flex items-center gap-2 text-lg transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add New Media
                </a>
            </div>
        </div>
        <div class="w-full px-4" x-data="{ showModal: false, modalType: '', modalSrc: '', modalTitle: '' }">
            @if($galleries->count() === 0)
                <div class="flex flex-col items-center justify-center py-32">
                    <svg class="w-24 h-24 text-gray-500 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 17l6-6a2 2 0 012.83 0l4.34 4.34a2 2 0 002.83 0L21 13"/></svg>
                    <h2 class="text-2xl font-bold text-gray-300 mb-2">No Media Yet</h2>
                    <p class="text-gray-400 mb-4">Start by adding photos or videos of your events and activities.</p>
                    <a href="{{ route('admin.gallery.create') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow-lg font-semibold transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add New Media
                    </a>
                </div>
            @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                @foreach($galleries as $item)
                <div class="group gallery-item cursor-pointer" @click="showModal = true; modalType = '{{ $item->type }}'; modalSrc = '{{ asset('storage/' . $item->file_path) }}'; modalTitle = '{{ $item->title }}';">
                    <div class="relative w-full aspect-[4/3] bg-slate-800 overflow-hidden rounded-2xl shadow-lg border border-slate-700 flex flex-col">
                        @if($item->type === 'image')
                            <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover rounded-2xl transition-transform duration-200 group-hover:scale-105" />
                        @else
                            <video src="{{ asset('storage/' . $item->file_path) }}" class="w-full h-full object-cover rounded-2xl" preload="metadata" muted></video>
                            <div class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <svg class="w-16 h-16 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="text-base font-bold text-white truncate">{{ $item->title }}</div>
                            @if($item->category)
                            <span class="bg-blue-900 text-blue-200 text-xs px-2 py-0.5 rounded-full">{{ ucfirst($item->category) }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-400">{{ $item->event_date ? date('d M Y',strtotime($item->event_date)) : '' }}</div>
                        <div class="flex gap-2 mt-2">
                            <a href="{{ route('admin.gallery.edit', $item->id) }}" class="px-3 py-1 rounded bg-blue-700 text-white text-xs font-semibold flex items-center gap-1 hover:bg-blue-800 transition" @click.stop><i class="fa fa-edit"></i> Edit</a>
                            <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this item?')" @click.stop>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs font-semibold flex items-center gap-1 hover:bg-red-700 transition"><i class="fa fa-trash"></i> Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Modal Preview -->
            <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/70" @click.self="showModal = false" style="display: none;">
                <template x-if="modalType === 'image'">
                    <img :src="modalSrc" :alt="modalTitle" class="max-w-3xl max-h-[80vh] rounded-lg shadow-2xl border-4 border-white" />
                </template>
                <template x-if="modalType === 'video'">
                    <video :src="modalSrc" controls autoplay class="max-w-3xl max-h-[80vh] rounded-lg shadow-2xl border-4 border-white bg-black"></video>
                </template>
                <button @click="showModal = false" class="absolute top-6 right-8 text-white text-3xl font-bold bg-black/40 rounded-full px-3 py-1 hover:bg-black/80">&times;</button>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
