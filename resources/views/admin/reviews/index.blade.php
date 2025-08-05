@extends('layouts.admin')
@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Guest Reviews</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded shadow">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-3 px-4 text-left">Name</th>
                    <th class="py-3 px-4 text-left">Date</th>
                    <th class="py-3 px-4 text-center">Score</th>
                    <th class="py-3 px-4 text-left">Review</th>
                    <th class="py-3 px-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-4">{{ $review->name }}</td>
                    <td class="py-2 px-4">{{ $review->date }}</td>
                    <td class="py-2 px-4 text-center font-bold text-red-600">{{ $review->stars }} / 5</td>
                    <td class="py-2 px-4 max-w-xs truncate">{{ $review->review }}</td>
                    <td class="py-2 px-4 text-center">
                        <a href="{{ route('admin.reviews.show', $review->id) }}" class="inline-block px-3 py-1 text-sm bg-cyan-600 text-white rounded hover:bg-cyan-700">Detail</a>
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this review?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-gray-400 py-6">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
</div>
@endsection
