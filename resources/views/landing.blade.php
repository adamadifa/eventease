@extends('layouts.app')

@section('content')
    @php
        $customMaxWidth = $customMaxWidth ?? '1700px';
    $heroHeight = $heroHeight ?? 'h-[40rem]';
    @endphp
<div>
    <!-- Hero -->
    <section class="flex flex-col items-center justify-center text-center py-12 md:py-16 px-4" style="background:none;">
        <div class="relative w-full" style="max-width: {{ $customMaxWidth }}; margin-left:auto; margin-right:auto; background:none;">
            <img src="/images/amaris-hotel-tasikmalaya.jpg" alt="Hotel Lobby" class="rounded-2xl w-full {{ $heroHeight }} object-cover shadow-xl border-4 border-white" style="max-width:100%;">
            <!-- Gradient overlay -->
            <div class="absolute inset-0 rounded-2xl bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 pointer-events-none animate-fadeIn">
                <h1 class="text-4xl md:text-7xl font-extrabold text-white drop-shadow-2xl mb-4 pointer-events-auto animate-fadeIn">Amaris Hotel Tasikmalaya</h1>
                <p class="text-lg md:text-3xl text-white/90 drop-shadow mb-8 pointer-events-auto animate-fadeIn" style="animation-delay:0.2s; color: white !important;">Amaris Hotel Tasikmalaya is the perfect place for your next event, with versatile meeting spaces and modern amenities.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <h2 class="font-display text-5xl md:text-6xl font-extrabold mb-6 md:mb-8 text-center text-gray-900">Why Amaris Hotel Tasikmalaya</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8 text-xl font-sans">
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <!-- SVG Icon -->
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 12.414a4 4 0 10-5.657 5.657l4.243 4.243a8 8 0 1011.314-11.314l-4.243 4.243a4 4 0 00-5.657 5.657z" /></svg>
                <div class="font-semibold text-gray-800 mb-1">Convenient location in the heart of the city</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6c0-2.21 3.582-4 8-4s8 1.79 8 4v8c0 2.21-3.582 4-8 4z" /></svg>
                <div class="font-semibold text-gray-800 mb-1">Affordable packages tailored to your needs</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6c0-2.21 3.582-4 8-4s8 1.79 8 4v8c0 2.21-3.582 4-8 4z" /></svg>
                <div class="font-semibold text-gray-800 mb-1">Professional service from our experienced team</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-1.79-8-4V6c0-2.21 3.582-4 8-4s8 1.79 8 4v8c0 2.21-3.582 4-8 4z" /></svg>
                <div class="font-semibold text-gray-800 mb-1">International standards for quality and comfort</div>
            </div>
        </div>
    </section>

    <!-- Meeting Spaces -->
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <h2 class="font-display text-5xl md:text-6xl font-extrabold mb-6 md:mb-8 text-gray-900">Versatile Meeting Spaces</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 text-xl font-sans">
            <div class="bg-white rounded-2xl shadow overflow-hidden border border-gray-200 flex flex-col transition-transform duration-200 hover:scale-105">
                <img src="/images/ballroom.JPG" alt="Ballroom" class="w-full h-44 object-cover filter grayscale">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="font-semibold text-gray-800">Ballroom</div>
                    <div class="text-gray-500 text-sm">For large events</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow overflow-hidden border border-gray-200 flex flex-col transition-transform duration-200 hover:scale-105">
                <img src="/images/meetingroom.JPG" alt="Meeting Room" class="w-full h-44 object-cover filter grayscale">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="font-semibold text-gray-800">Meeting Room</div>
                    <div class="text-gray-500 text-sm">For small events</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow overflow-hidden border border-gray-200 flex flex-col transition-transform duration-200 hover:scale-105">
                <img src="/images/aspace.jpg" alt="Pre-Function Area" class="w-full h-44 object-cover filter grayscale">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="font-semibold text-gray-800">ASpace</div>
                    <div class="text-gray-500 text-sm">Spacious area for breaks</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Planning CTA -->
    <section class="py-12 md:py-16 px-4 mx-auto text-center" style="max-width: {{ $customMaxWidth }};">
        <h2 class="font-display text-5xl md:text-6xl font-extrabold mb-4 text-gray-900">Ready to start planning your event?</h2>
        <p class="mb-6 md:mb-8 text-2xl text-gray-600 font-sans">Our professional team is here to help you every step of the way.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center text-2xl font-bold font-sans">
            <a href="/events" class="bg-red-600 text-white px-8 py-3 rounded-full hover:bg-red-700 transition shadow flex items-center gap-2 justify-center">
                <!-- Calendar Icon -->
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" fill="none"/><line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2"/><line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2"/><line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2"/></svg>
                View Meeting Packages
            </a>
            <a href="/booking" class="bg-white text-red-600 border border-red-600 px-8 py-3 rounded-full font-semibold hover:bg-red-600 hover:text-white transition shadow flex items-center gap-2 justify-center">
                <!-- Edit Icon -->
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 113 3L7 19.5 3 21l1.5-4L16.5 3.5z"/></svg>
                Start Planning
            </a>
        </div>
    </section>

    <!-- Our Services -->
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <h2 class="font-display text-5xl md:text-6xl font-extrabold mb-6 md:mb-8 text-gray-900">Our Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8 text-xl font-sans">
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                <div class="font-semibold text-gray-800 mb-1">Complimentary Wi-Fi</div>
                <div class="text-gray-500 text-sm">Complimentary Wi-Fi</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <div class="font-semibold text-gray-800 mb-1">On-site catering services</div>
                <div class="text-gray-500 text-sm">On-site catering services</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-6 0h6"/></svg>
                <div class="font-semibold text-gray-800 mb-1">Audiovisual equipment</div>
                <div class="text-gray-500 text-sm">Audiovisual equipment</div>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center border border-gray-200 transition hover:shadow-lg hover:border-red-500 cursor-pointer">
                <svg class="w-10 h-10 mb-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75"/></svg>
                <div class="font-semibold text-gray-800 mb-1">Professional event planning team</div>
                <div class="text-gray-500 text-sm">Professional event planning team</div>
            </div>
        </div>
    </section>

    <!-- Review Form -->
    @php $user = Auth::user(); @endphp
    @if($user && !$user->is_admin)
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <div class="bg-white rounded-2xl shadow p-8 border border-gray-200 max-w-full">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <form action="{{ route('guest-review.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-semibold mb-1">Your Name</label>
                        <input type="text" name="name" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-red-400" required maxlength="50" value="{{ $user->name }}" readonly>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Your Review</label>
                        <textarea name="review" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-red-400" rows="3" required maxlength="1000"></textarea>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Rating</label>
                    <div class="flex gap-4 items-center" id="rating-group">
                        @for($i=1;$i<=5;$i++)
                            <button type="button"
                                class="rating-btn w-12 h-12 rounded-full border-2 border-gray-300 flex items-center justify-center text-xl font-bold bg-white transition hover:border-red-500 hover:text-red-600 focus:outline-none"
                                data-value="{{ $i }}">
                                {{ $i }}
                            </button>
                        @endfor
                        <input type="hidden" name="stars" id="rating-input" value="5">
                    </div>
                </div>
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded font-bold hover:bg-red-700 w-full">Submit Review</button>
            </form>
        </div>
    </section>
    @elseif(!$user)
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <div class="bg-white rounded-2xl shadow p-8 border border-gray-200 max-w-full text-center">
            <p class="text-lg text-gray-700 mb-4">You must <a href='{{ route('login') }}' class='text-red-600 underline font-semibold'>login</a> as a user to write a review.</p>
            </div>
    </section>
    @endif

    @php
        $reviews = \App\Models\GuestReview::orderBy('created_at', 'desc')->get();
    @endphp

    <!-- Testimonials -->
    <section class="py-12 md:py-16 px-4 mx-auto" style="max-width: {{ $customMaxWidth }};">
        <h2 class="font-display text-5xl md:text-6xl font-extrabold mb-6 md:mb-8 text-gray-900">What Our Guests Say</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xl font-sans">
            @forelse($reviews as $review)
            <div class="bg-white rounded-2xl shadow p-6 border border-gray-200 flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-xl font-bold text-gray-500">{{ strtoupper(substr($review->name,0,1)) }}</div>
                <div class="flex-1">
                    <div class="font-semibold text-gray-800 flex items-center gap-2">{{ $review->name }} <span class="text-gray-400 text-xs">{{ $review->date }}</span></div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-lg font-bold text-red-600">{{ $review->stars }}</span>
                        <span class="text-gray-500">/ 5</span>
                    </div>
                    <div class="text-gray-700">{{ $review->review }}</div>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 col-span-2">No reviews yet. Be the first to write one!</div>
            @endforelse
        </div>
    </section>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ratingBtns = document.querySelectorAll('.rating-btn');
    const ratingInput = document.getElementById('rating-input');
    let selected = parseInt(ratingInput.value) || 0;

    function updateRatingUI(val) {
        ratingBtns.forEach((btn, idx) => {
            if (idx < val) {
                btn.classList.add('bg-red-600', 'text-white', 'border-red-600');
                btn.classList.remove('bg-white', 'text-gray-800');
            } else {
                btn.classList.remove('bg-red-600', 'text-white', 'border-red-600');
                btn.classList.add('bg-white', 'text-gray-800');
            }
        });
    }
    ratingBtns.forEach((btn, idx) => {
        btn.addEventListener('click', function() {
            selected = idx + 1;
            ratingInput.value = selected;
            updateRatingUI(selected);
        });
        btn.addEventListener('mouseenter', function() {
            updateRatingUI(idx + 1);
        });
        btn.addEventListener('mouseleave', function() {
            updateRatingUI(selected);
        });
    });
    updateRatingUI(selected);
});
</script>
