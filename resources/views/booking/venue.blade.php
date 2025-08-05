@extends('layouts.app')
@section('content')
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush
<div class="mx-auto py-12 px-4" style="max-width: 1700px;" x-data="{ showModal: false, modalImg: '' }">
    <h1 class="text-5xl font-extrabold mb-4 text-[#181010]">Venue</h1>
    <h2 class="text-3xl font-bold mb-8 text-[#181010]">Venue Showcase</h2>
    <div class="flex flex-col gap-6">
        @foreach($rooms as $room)
        <div class="flex flex-col md:flex-row bg-white rounded-xl shadow p-0 md:p-0 overflow-hidden group hover:shadow-lg transition-all duration-200">
            <div class="w-full md:w-2/5 flex-shrink-0 flex items-center">
                @php $firstImg = $room->images->first(); @endphp
                <img src="{{ $firstImg ? asset('storage/'.$firstImg->image_path) : 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=600&q=80&sat=0' }}" alt="{{ $room->name }}" class="object-cover w-full max-w-full h-48 md:h-56 rounded-xl md:rounded-none md:rounded-l-xl transition-transform duration-200 group-hover:scale-105 cursor-pointer venue-gallery-thumb" data-room-id="{{ $room->id }}" />
            </div>
            <div class="flex-1 flex flex-col justify-between p-10 md:p-6">
                <div>
                    <p class="text-[#181010] text-2xl md:text-2xl font-bold mb-1">{{ $room->name }}</p>
                    <p class="text-blue-700 text-base md:text-xl font-semibold mb-2">Capacity: {{ $room->capacity }}</p>
                    <div class="text-gray-700 text-lg md:text-xl font-medium mb-4 leading-relaxed text-justify" style="text-align: justify;">
                        <style>
                            .venue-desc p { margin-bottom: 1em; }
                        </style>
                        <div class="venue-desc">
                            {!! $room->description ?? '-' !!}
                        </div>
                    </div>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('booking.form', ['room_id' => $room->id]) }}" class="inline-block rounded-lg px-5 py-2 bg-blue-700 border border-blue-700 text-white text-sm font-bold shadow hover:bg-blue-900 transition">Book</a>
                </div>
            </div>
        </div>
        <!-- Modal Gallery Swiper -->
        <div id="venueGalleryModal-{{ $room->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 hidden" onclick="if(event.target === this) closeVenueGallery({{ $room->id }})">
            <div class="relative w-full max-w-3xl">
                <div class="swiper venue-modal-swiper-{{ $room->id }}">
                    <div class="swiper-wrapper">
                        @foreach($room->images as $img)
                            <div class="swiper-slide flex items-center justify-center">
                                <img src="{{ asset('storage/'.$img->image_path) }}" class="max-h-[80vh] w-auto rounded-xl shadow-2xl border-4 border-white object-contain" />
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <button onclick="closeVenueGallery({{ $room->id }})" class="absolute top-4 right-4 text-white text-3xl font-bold bg-black/50 rounded-full px-3 py-1 hover:bg-black/80">&times;</button>
            </div>
        </div>
        @endforeach
    </div>
    <!-- Modal Gambar Besar -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70" @click.self="showModal = false">
        <img :src="modalImg" class="max-w-3xl w-full max-h-[90vh] rounded-xl shadow-2xl border-4 border-white object-contain" />
        <button @click="showModal = false" class="absolute top-4 right-4 text-white text-3xl font-bold bg-black/50 rounded-full px-3 py-1 hover:bg-black/80">&times;</button>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.venueSwipers = {};
        @foreach($rooms as $room)
        window.venueSwipers[{{ $room->id }}] = new Swiper('.venue-modal-swiper-{{ $room->id }}', {
            slidesPerView: 1,
            spaceBetween: 0,
            pagination: { el: '.venue-modal-swiper-{{ $room->id }} .swiper-pagination', clickable: true },
            navigation: {
                nextEl: '.venue-modal-swiper-{{ $room->id }} .swiper-button-next',
                prevEl: '.venue-modal-swiper-{{ $room->id }} .swiper-button-prev',
            },
        });
        @endforeach

        // Delegasi klik gambar venue agar modal gallery terbuka
        document.querySelectorAll('.venue-gallery-thumb').forEach(function(img) {
            img.addEventListener('click', function(e) {
                var roomId = this.getAttribute('data-room-id');
                openVenueGallery(roomId, 0);
            });
        });
    });
    function openVenueGallery(roomId, slideIdx) {
        // Tutup semua modal lain dulu
        document.querySelectorAll('[id^="venueGalleryModal-"]').forEach(function(modal) {
            modal.classList.add('hidden');
        });
        var modal = document.getElementById('venueGalleryModal-' + roomId);
        if (modal) {
            modal.classList.remove('hidden');
            setTimeout(function() {
                var swiper = window.venueSwipers && window.venueSwipers[roomId];
                if (swiper && typeof slideIdx !== 'undefined') {
                    swiper.slideTo(slideIdx, 0);
                }
            }, 150);
        }
    }
    function closeVenueGallery(roomId) {
        var modal = document.getElementById('venueGalleryModal-' + roomId);
        if (modal) {
            modal.classList.add('hidden');
        }
    }
</script>
@endpush
