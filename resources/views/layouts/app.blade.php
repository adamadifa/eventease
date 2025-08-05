<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Eventease</title>
    <link rel="icon" type="image/png" href="/images/eventease-logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white min-h-screen flex flex-col font-sans" x-data="{ open: false, userMenuOpen: false }">
    <!-- Navbar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Left: Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center">
                        <img src="/images/amaris-logo2.png" alt="Amaris Hotel Logo" style="height: 120px; width: auto;">
                    </a>
                </div>

                <!-- Center: Navigation -->
                <nav class="hidden md:flex items-center space-x-1 text-gray-600 font-medium text-lg">
                    <a href="/" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('/') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">Home</a>
                    <a href="/events" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('events*') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">Events</a>
                    <a href="/booking" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('booking*') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">Book</a>
                    <a href="/my-bookings" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('my-bookings*') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">My Bookings</a>
                    <a href="/venue" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('venue*') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">Venue</a>
                    <a href="/gallery" class="px-4 py-2 rounded-md transition-colors duration-200 {{ request()->is('gallery') ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">Gallery</a>
                </nav>

                <!-- Right: Auth Buttons / User Menu -->
                <div class="hidden md:flex items-center gap-4">
                    <!-- Call Button -->
                    <a href="tel:0265330000" class="bg-red-600 text-white px-4 py-2 rounded-full font-semibold hover:bg-red-700 transition-all duration-200 flex items-center gap-2 shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M6.62 10.79a15.45 15.45 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.27 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1v3.5c0 .55-.45 1-1 1C11.36 21.98 4.02 14.64 4.02 6c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.1.35.01.75-.28 1.02l-2.2 2.2z"></path></svg>
                        <span class="text-lg">(0265) 330 000</span>
                    </a>

                    <!-- Guest: Login/Register Buttons -->
                    @guest
                    <div class="flex items-center gap-3">
                        <button onclick="showAuthModal('login')" class="text-gray-700 hover:text-red-600 font-medium transition-colors duration-200">
                            Sign in
                        </button>
                        <button onclick="showAuthModal('register')" class="bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition-colors duration-200 shadow-sm hover:shadow-md">
                            Sign up
                        </button>
                    </div>
                    @endguest

                    <!-- Authenticated: User Menu -->
                    @auth
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors duration-200 focus:outline-none">
                            <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- User Dropdown Menu -->
                        <div x-show="userMenuOpen" @click.away="userMenuOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-4 md:right-0 left-auto mt-2 w-64 max-w-xs bg-white rounded-xl shadow-2xl border border-gray-100 py-3 z-50 ring-1 ring-black/5">
                            <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
                                <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white font-bold text-lg text-center">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-base font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            <div class="py-2">
                                <a href="/profile" class="flex items-center gap-3 px-5 py-2 text-base text-gray-700 hover:bg-gray-100 rounded transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Profile</span>
                                </a>
                                <a href="/my-bookings" class="flex items-center gap-3 px-5 py-2 text-base text-gray-700 hover:bg-gray-100 rounded transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <span>My Bookings</span>
                                </a>
                            </div>
                            <div class="border-t border-gray-100 pt-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full px-5 py-2 text-base text-gray-700 hover:bg-gray-100 rounded transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span>Sign out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-red-500">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-6 w-6" :class="{'hidden': open, 'block': !open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="h-6 w-6" :class="{'hidden': !open, 'block': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" class="md:hidden" @click.away="open = false">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" class="block px-3 py-2 rounded-md font-medium {{ request()->is('/') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Home</a>
                <a href="/events" class="block px-3 py-2 rounded-md font-medium {{ request()->is('events*') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Events</a>
                <a href="/booking" class="block px-3 py-2 rounded-md font-medium {{ request()->is('booking*') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Book</a>
                <a href="/my-bookings" class="block px-3 py-2 rounded-md font-medium {{ request()->is('my-bookings*') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">My Bookings</a>
                <a href="/venue" class="block px-3 py-2 rounded-md font-medium {{ request()->is('venue*') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Venue</a>
                <a href="/gallery" class="block px-3 py-2 rounded-md font-medium {{ request()->is('gallery') ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Gallery</a>

                <!-- Mobile Auth -->
                @guest
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="flex items-center gap-3">
                        <button onclick="showAuthModal('login')" class="flex-1 text-center px-3 py-2 text-gray-700 font-medium hover:text-red-600">
                            Sign in
                        </button>
                        <button onclick="showAuthModal('register')" class="flex-1 bg-red-600 text-white px-3 py-2 rounded-lg font-medium hover:bg-red-700">
                            Sign up
                        </button>
                    </div>
                </div>
                @endguest

                @auth
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="flex items-center px-3 py-2">
                        <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-semibold text-sm mr-3">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <a href="/profile" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="/my-bookings" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">My Bookings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</button>
                        </form>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center items-center text-sm">
                <div class="text-gray-500 text-center w-full">
                    JL. KHZ. Mustofa No. 382, Tasikmalaya, Jawa Barat 46126<br>
                    Telp: (0265) 330 000 | Email: info@amaristasikmalaya.com
                </div>
            </div>
            <div class="mt-6 border-t border-gray-200 pt-6 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} Amaris Hotel Tasikmalaya. All rights reserved.
            </div>
        </div>
    </footer>

    @yield('scripts')
    @stack('scripts')

    <!-- Professional Auth Modal -->
    <div id="auth-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-all duration-300 hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto relative animate-fade-in border border-gray-200">
            <button id="auth-modal-close" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-2xl font-bold focus:outline-none z-10">&times;</button>

            <div class="p-8">
                <!-- Tab Headers -->
                <div class="flex justify-center gap-1 mb-8 bg-gray-100 rounded-lg p-1">
                    <button id="tab-register" class="flex-1 px-4 py-2 text-sm font-medium rounded-md focus:outline-none transition-all duration-200">Register</button>
                    <button id="tab-login" class="flex-1 px-4 py-2 text-sm font-medium rounded-md focus:outline-none transition-all duration-200">Login</button>
                </div>

                <!-- Register Form -->
                <form id="register-form" method="POST" action="{{ route('ajax.register') }}" class="space-y-4 hidden">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="reg_name">Full Name</label>
                        <input id="reg_name" name="name" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200"
                               placeholder="Enter your full name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="reg_email">Email Address</label>
                        <input id="reg_email" name="email" type="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200"
                               placeholder="Enter your email">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="reg_guest_phone">Phone Number</label>
                        <input id="reg_guest_phone" name="guest_phone" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200"
                               placeholder="Enter your phone number">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="reg_password">Password</label>
                        <div class="relative">
                            <input id="reg_password" name="password" type="password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 pr-10"
                                   placeholder="Create a password">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600" onclick="togglePassword('reg_password')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="reg_password_confirmation">Confirm Password</label>
                        <div class="relative">
                            <input id="reg_password_confirmation" name="password_confirmation" type="password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 pr-10"
                                   placeholder="Confirm your password">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600" onclick="togglePassword('reg_password_confirmation')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Create Account
                    </button>

                    <div class="text-center text-sm text-gray-600">
                        Already have an account?
                        <button type="button" id="switch-to-login" class="text-red-600 hover:text-red-700 font-medium">Sign in</button>
                    </div>
                </form>

                <!-- Login Form -->
                <form id="login-form" method="POST" action="{{ route('ajax.login') }}" class="space-y-4 hidden">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="log_email">Email Address</label>
                        <input id="log_email" name="email" type="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200"
                               placeholder="Enter your email">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="log_password">Password</label>
                        <div class="relative">
                            <input id="log_password" name="password" type="password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 pr-10"
                                   placeholder="Enter your password">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600" onclick="togglePassword('log_password')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('password.request') }}" class="text-sm text-red-600 hover:text-red-700">Forgot password?</a>
                    </div>

                    <button type="submit" class="w-full py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Sign In
                    </button>

                    <div class="text-center text-sm text-gray-600">
                        Don't have an account?
                        <button type="button" id="switch-to-register" class="text-red-600 hover:text-red-700 font-medium">Sign up</button>
                    </div>
                </form>

                <!-- Loading, Error, Success States -->
                <div id="auth-modal-loading" class="hidden text-center py-4">
                    <div class="inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-gray-600">Processing...</span>
                    </div>
                </div>

                <div id="auth-modal-error" class="hidden text-center py-3 px-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-red-600 font-medium" id="error-message"></span>
                    </div>
                </div>

                <div id="auth-modal-success" class="hidden text-center py-3 px-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-green-600 font-medium" id="success-message"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .animate-fade-in {
        animation: fadeIn 0.3s cubic-bezier(0.4, 0, 0.2, 1) both;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Global variables
        const authModal = document.getElementById('auth-modal');
        const authModalClose = document.getElementById('auth-modal-close');
        const tabRegister = document.getElementById('tab-register');
        const tabLogin = document.getElementById('tab-login');
        const registerForm = document.getElementById('register-form');
        const loginForm = document.getElementById('login-form');
        const switchToLogin = document.getElementById('switch-to-login');
        const switchToRegister = document.getElementById('switch-to-register');
        const errorDiv = document.getElementById('auth-modal-error');
        const successDiv = document.getElementById('auth-modal-success');
        const loadingDiv = document.getElementById('auth-modal-loading');
        const errorMessage = document.getElementById('error-message');
        const successMessage = document.getElementById('success-message');

        // Global function to show auth modal
        window.showAuthModal = function(tab) {
            if (!authModal) return;

            authModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            if (tab === 'login') {
                showLoginTab();
            } else {
                showRegisterTab();
            }

            hideMessages();
        };

        function showLoginTab() {
            tabLogin.classList.add('bg-white', 'text-gray-900', 'shadow-sm');
            tabRegister.classList.remove('bg-white', 'text-gray-900', 'shadow-sm');
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
        }

        function showRegisterTab() {
            tabRegister.classList.add('bg-white', 'text-gray-900', 'shadow-sm');
            tabLogin.classList.remove('bg-white', 'text-gray-900', 'shadow-sm');
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        }

        function hideModal() {
            if (authModal) {
                authModal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function hideMessages() {
            if (errorDiv) errorDiv.classList.add('hidden');
            if (successDiv) successDiv.classList.add('hidden');
            if (loadingDiv) loadingDiv.classList.add('hidden');
        }

        function showLoading() {
            hideMessages();
            if (loadingDiv) loadingDiv.classList.remove('hidden');
        }

        function showError(message) {
            hideMessages();
            if (errorDiv && errorMessage) {
                errorMessage.textContent = message;
                errorDiv.classList.remove('hidden');
            }
        }

        function showSuccess(message) {
            hideMessages();
            if (successDiv && successMessage) {
                successMessage.textContent = message;
                successDiv.classList.remove('hidden');
            }
        }

        // Event listeners
        if (tabRegister) tabRegister.onclick = function() { showRegisterTab(); };
        if (tabLogin) tabLogin.onclick = function() { showLoginTab(); };
        if (switchToLogin) switchToLogin.onclick = function(e) { e.preventDefault(); showLoginTab(); };
        if (switchToRegister) switchToRegister.onclick = function(e) { e.preventDefault(); showRegisterTab(); };
        if (authModalClose) authModalClose.onclick = hideModal;
        if (authModal) authModal.onclick = function(e) { if (e.target === authModal) hideModal(); };

        // Form submissions with AJAX
        if (registerForm) {
            registerForm.onsubmit = function(e) {
                e.preventDefault();
                showLoading();

                const formData = new FormData(registerForm);

                fetch(registerForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Account created successfully! Redirecting...');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showError(data.message || 'Registration failed. Please try again.');
                    }
                })
                .catch(error => {
                    showError('An error occurred. Please try again.');
                });
            };
        }

        if (loginForm) {
            loginForm.onsubmit = function(e) {
                e.preventDefault();
                showLoading();

                const formData = new FormData(loginForm);

                fetch(loginForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Login successful! Redirecting...');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showError(data.message || 'Login failed. Please check your credentials.');
                    }
                })
                .catch(error => {
                    showError('An error occurred. Please try again.');
                });
            };
        }

        // Password toggle function
        window.togglePassword = function(id) {
            const input = document.getElementById(id);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        };

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !authModal.classList.contains('hidden')) {
                hideModal();
            }
        });
    });
    </script>
</body>
</html>
