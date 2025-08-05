@extends('layouts.app')
@section('content')
@php
    $customMaxWidth = $customMaxWidth ?? '1700px';
@endphp
<div class="mx-auto py-12 px-4" style="max-width: {{ $customMaxWidth }};" x-data="{ showModal: false, modalImg: '' }">
    <h1 class="text-5xl font-extrabold mb-4 text-[#181010]">Meetings & Events</h1>
    <h2 class="text-3xl font-bold mb-8 text-[#181010]">Meeting & Event Packages</h2>
    <div class="flex flex-col gap-8">
        @foreach($events as $event)
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow p-4 gap-6 items-stretch">
            <div class="w-full md:w-2/5 flex-shrink-0 flex items-center justify-center">
                <div class="w-full bg-white rounded-lg overflow-hidden flex items-center justify-center cursor-pointer" @click="showModal = true; modalImg = '{{ $event->image ? asset('storage/'.$event->image) : 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=600&q=80&sat=0' }}'">
                    <img src="{{ $event->image ? asset('storage/'.$event->image) : 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=600&q=80&sat=0' }}" alt="{{ $event->name }}" class="object-contain w-full max-w-xs md:max-w-sm max-h-80 md:max-h-96 p-2 bg-white rounded-lg shadow transition-transform duration-200 hover:scale-105" />
                </div>
            </div>
            <div class="flex w-full flex-col justify-center gap-3 py-2 md:py-4 md:px-4">
                <p class="text-[#181010] text-2xl md:text-3xl font-extrabold leading-tight tracking-[-0.015em]">{{ $event->name }}</p>
                <p class="text-[#d60000] text-xl md:text-2xl font-bold mb-1">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                <p class="text-[#8d5e5e] text-lg md:text-xl font-normal leading-normal mb-4">{{ $event->description ?? '-' }}</p>
                <div class="flex flex-row gap-3 mt-auto flex-wrap">
                    <a href="{{ route('booking.form', ['event_id' => $event->id]) }}"
                       class="flex items-center justify-center w-auto whitespace-nowrap rounded-lg px-6 py-2 bg-blue-700 border border-blue-700 text-white text-base font-bold leading-normal shadow hover:bg-blue-900 transition focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                        Book Now
                    </a>
                    <a href="{{ route('events.show', $event) }}"
                       class="flex items-center justify-center w-auto whitespace-nowrap rounded-lg px-6 py-2 bg-gray-200 border border-gray-300 text-black-700 text-base font-bold leading-normal shadow hover:bg-gray-300 transition focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <!-- Modal for image preview -->
    <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/70" @click.self="showModal = false" style="display: none;">
        <img :src="modalImg" class="max-w-3xl max-h-[80vh] rounded-lg shadow-2xl border-4 border-white" alt="Preview" />
        <button @click="showModal = false" class="absolute top-6 right-8 text-white text-3xl font-bold bg-black/40 rounded-full px-3 py-1 hover:bg-black/80">&times;</button>
    </div>
</div>
@endsection
