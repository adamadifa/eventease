<aside class="fixed top-0 left-0 h-full w-64 bg-gray-900 shadow-lg z-20 flex flex-col">
    <div class="flex flex-col items-center py-8">
        <span class="text-cyan-400 text-2xl font-extrabold tracking-widest font-[Orbitron] mb-8">EVENTEASE</span>
        <nav class="flex-1 w-full">
            <ul class="space-y-2 w-full">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.dashboard') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0v6m0 0H7m6 0h6" /></svg></span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reservations') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.reservations') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></span>
                        Reservation
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.in-house.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.in-house.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75" /></svg></span>
                        Inhouse List
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.availability') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.availability') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg></span>
                        Availability
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.events') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.events') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-6 4h6a2 2 0 002-2v-5a2 2 0 00-2-2h-1V7a2 2 0 00-2-2h-2a2 2 0 00-2 2v5H7a2 2 0 00-2 2v5a2 2 0 002 2z" /></svg></span>
                        Event
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.rooms.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.rooms.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2">
                          <svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21V7a2 2 0 012-2h2a2 2 0 012 2v14M13 21V3a2 2 0 012-2h2a2 2 0 012 2v18M9 21h6"/>
                          </svg>
                        </span>
                        Venue
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.gallery.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.gallery.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 17l6-6a2 2 0 012.83 0l4.34 4.34a2 2 0 002.83 0L21 13"/></svg></span>
                        Gallery
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.payments.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.payments.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2M5 9h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2zm7 4h.01" /></svg></span>
                        Payment
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.reviews.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2m4-4h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg></span>
                        Review
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.index') }}" class="block px-6 py-3 rounded-lg transition text-white hover:bg-cyan-800 {{ request()->routeIs('admin.reports.*') ? 'bg-cyan-900 font-bold' : '' }}">
                        <span class="mr-2"><svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-6 4h6a2 2 0 002-2v-5a2 2 0 00-2-2h-1V7a2 2 0 00-2-2h-2a2 2 0 00-2 2v5H7a2 2 0 00-2 2v5a2 2 0 002 2z" /></svg></span>
                        Report
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <div class="mt-auto mb-8 px-6">
        <div class="flex flex-col items-center">
            <div class="text-white font-semibold mb-2">{{ Auth::user()->name }}</div>
            <div class="text-gray-400 text-xs mb-4">{{ Auth::user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white py-2 rounded-lg transition">Log Out</button>
                </form>
        </div>
    </div>
</aside>
