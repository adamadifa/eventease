@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center">
        <div class="w-28 h-28 rounded-full bg-red-600 flex items-center justify-center text-white text-5xl font-bold mb-4 shadow-lg">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Edit Profile</h2>
        <p class="text-gray-500 mb-6">Update your personal information, email, and password.</p>
        <form method="post" action="{{ route('profile.update') }}" class="w-full max-w-lg space-y-6">
            @csrf
            @method('patch')
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input id="name" name="name" type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @error('name')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="text-xs text-yellow-600 mt-2">
                        Your email address is unverified.
                        <button form="send-verification" class="underline text-yellow-700 hover:text-yellow-900">Resend verification email</button>
                    </div>
                    @if (session('status') === 'verification-link-sent')
                        <div class="text-xs text-green-600 mt-1">A new verification link has been sent to your email address.</div>
                    @endif
                @endif
            </div>
            <div>
                <label for="guest_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input id="guest_phone" name="guest_phone" type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" value="{{ old('guest_phone', $user->guest_phone) }}" autocomplete="tel">
                @error('guest_phone')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition-colors duration-200 shadow">Save Changes</button>
            </div>
            @if (session('status') === 'profile-updated')
                <div class="text-green-600 text-sm text-center">Profile updated successfully.</div>
            @endif
        </form>
        <div class="w-full max-w-lg mt-10 border-t pt-8">
            <h3 class="text-xl font-bold mb-4 text-gray-800">Change Password</h3>
            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <input id="current_password" name="current_password" type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" required autocomplete="current-password">
                    @error('current_password')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input id="password" name="password" type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" required autocomplete="new-password">
                    @error('password')<div class="text-red-500 text-xs mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200" required autocomplete="new-password">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-900 transition-colors duration-200 shadow">Change Password</button>
                </div>
                @if (session('status') === 'password-updated')
                    <div class="text-green-600 text-sm text-center">Password updated successfully.</div>
                @endif
            </form>
        </div>
        <div class="w-full max-w-lg mt-10 border-t pt-8">
            <h3 class="text-xl font-bold mb-4 text-gray-800">Delete Account</h3>
            <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                @csrf
                @method('delete')
                <button type="submit" class="bg-gray-200 text-red-700 px-6 py-2 rounded-lg font-semibold hover:bg-red-600 hover:text-white transition-colors duration-200 shadow">Delete Account</button>
            </form>
        </div>
    </div>
</div>
@endsection
