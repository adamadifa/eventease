@extends('layouts.admin')
@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Review Detail</h1>
    <div class="bg-white rounded shadow p-6 mb-6">
        <div class="mb-2"><span class="font-semibold">Name:</span> {{ $review->name }}</div>
        <div class="mb-2"><span class="font-semibold">Date:</span> {{ $review->date }}</div>
        <div class="mb-2"><span class="font-semibold">Score:</span> <span class="font-bold text-red-600">{{ $review->stars }} / 5</span></div>
        <div class="mb-2"><span class="font-semibold">Review:</span><br><span class="text-gray-700">{{ $review->review }}</span></div>
    </div>
    <a href="{{ route('admin.reviews.index') }}" class="inline-block px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-700">Back to Reviews</a>
</div>
@endsection
