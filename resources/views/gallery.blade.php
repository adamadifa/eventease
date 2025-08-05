@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-12" style="max-width: 1700px;" x-data="{ showModal: false, modalType: '', modalSrc: '', modalTitle: '' }">
    <h1 class="text-5xl font-extrabold mb-4 text-[#181010]">Gallery</h1>
    <h2 class="text-3xl font-bold mb-8 text-[#181010]">Gallery Showcase</h2>
    <form id="galleryFilterForm" class="flex flex-wrap gap-3 mb-8">
        <select id="filterCategory" class="px-4 py-2 rounded-full border border-gray-300 bg-white shadow-sm">
            <option value="">All Categories</option>
            @foreach($galleries->pluck('category')->unique()->filter() as $cat)
                <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
            @endforeach
        </select>
        <select id="filterType" class="px-4 py-2 rounded-full border border-gray-300 bg-white shadow-sm">
            <option value="">All Types</option>
            <option value="image">Image</option>
            <option value="video">Video</option>
        </select>
        <select id="filterYear" class="px-4 py-2 rounded-full border border-gray-300 bg-white shadow-sm">
            <option value="">All Years</option>
            @foreach($galleries->pluck('event_date')->filter()->map(fn($d)=>date('Y',strtotime($d)))->unique() as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
    </form>
    <div id="galleryMasonry" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($galleries as $item)
        <div class="group gallery-item cursor-pointer"
             data-category="{{ $item->category }}"
             data-type="{{ $item->type }}"
             data-year="{{ $item->event_date ? date('Y',strtotime($item->event_date)) : '' }}"
             @click="showModal = true; modalType = '{{ $item->type }}'; modalSrc = '{{ asset('storage/' . $item->file_path) }}'; modalTitle = '{{ $item->title }}';">
            <div class="relative w-full aspect-[4/3] bg-gray-100 overflow-hidden rounded-2xl shadow-lg border border-gray-200 flex flex-col">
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
                    <div class="text-base font-bold text-gray-800 truncate">{{ $item->title }}</div>
                    @if($item->category)
                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">{{ ucfirst($item->category) }}</span>
                    @endif
                </div>
                <div class="text-xs text-gray-400">{{ $item->event_date ? date('M Y',strtotime($item->event_date)) : '' }}</div>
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
</div>
<script>
// Simple filter logic
const filterForm = document.getElementById('galleryFilterForm');
filterForm.addEventListener('change', function() {
    const cat = document.getElementById('filterCategory').value;
    const type = document.getElementById('filterType').value;
    const year = document.getElementById('filterYear').value;
    document.querySelectorAll('.gallery-item').forEach(item => {
        let show = true;
        if (cat && item.dataset.category !== cat) show = false;
        if (type && item.dataset.type !== type) show = false;
        if (year && item.dataset.year !== year) show = false;
        item.style.display = show ? '' : 'none';
    });
});
</script>
@endsection
