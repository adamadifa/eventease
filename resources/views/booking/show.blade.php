@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-7xl mx-auto">
        <!-- Breadcrumbs and Title -->
        <div class="mb-12">
            <div class="text-base text-gray-500 mb-2">
                <a href="{{ route('events.list') }}" class="hover:text-red-600">Meetings</a>
                <span class="mx-2">/</span>
                <span>Meeting Package Detail</span>
            </div>
            <h1 class="text-5xl font-bold text-gray-900">{{ $event->name }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-x-12">
            <!-- Left Column: Image & Details -->
            <div class="lg:col-span-3">
                @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}" class="object-contain w-full h-auto bg-white rounded-xl shadow-lg mb-12">
                @endif

                <!-- Executive Meeting Package (Booking Box) -->
                <div class="mb-16">
                    <div class="bg-white p-10 rounded-xl shadow-lg border border-gray-200">
                        <h2 class="text-4xl font-bold text-gray-800 mb-6">Executive Meeting Package</h2>
                        <p class="text-gray-700 text-xl mb-6 leading-relaxed">{{ $event->description }}</p>
                        <a href="{{ route('booking.form', ['event_id' => $event->id]) }}" class="w-full text-center bg-red-600 text-white px-8 py-4 rounded-lg hover:bg-red-700 transition duration-300 inline-block font-semibold text-xl">Book...</a>
                    </div>
                </div>

                <!-- Package Details -->
                <div class="mb-12">
                    <h2 class="text-4xl mt-8 font-bold text-gray-800 mb-6">Package Details</h2>
                    <div class="space-y-6 text-lg">
                        <div class="border-b border-gray-200 pb-5">
                            <p class="text-gray-500">Inclusions</p>
                            @if($event->inclusions)
                                <ul class="list-disc ml-6 mt-2 text-gray-900 font-medium">
                                    @foreach(explode("\n", $event->inclusions) as $inclusion)
                                        @if(trim($inclusion) !== '')
                                            <li>{{ $inclusion }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-400 mt-2">No inclusions listed.</p>
                            @endif
                        </div>
                        <div class="border-b border-gray-200 pb-5">
                            <p class="text-gray-500">Duration</p>
                            <p class="text-gray-900 mt-2 font-medium">{{ $event->duration ?? 'N/A' }}</p>
                        </div>
                        <div class="pb-5">
                            <p class="text-gray-500">Pricing</p>
                            <p class="text-gray-900 mt-2 font-medium">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Add-ons -->
                <div class="mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Add-ons</h2>
                    @if($event->addons)
                        <ul class="list-disc ml-6 text-lg text-gray-800">
                            @foreach(explode("\n", $event->addons) as $addon)
                                @if(trim($addon) !== '')
                                    <li>{{ $addon }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-400">No add-ons available.</p>
                    @endif
                </div>

                <!-- Terms and Conditions -->
                <div class="mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Terms and Conditions</h2>
                    @if($event->terms)
                        <p class="text-gray-700 leading-relaxed text-lg">{!! nl2br(e($event->terms)) !!}</p>
                    @else
                        <p class="text-gray-400 leading-relaxed text-lg">No terms and conditions provided.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
