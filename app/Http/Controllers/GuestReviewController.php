<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuestReview;

class GuestReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'review' => 'required|max:1000',
            'stars' => 'required|integer|min:1|max:5',
        ]);
        GuestReview::create([
            'name' => $request->name,
            'review' => $request->review,
            'stars' => $request->stars,
            'date' => now()->format('F d, Y'),
        ]);
        return redirect()->back()->with('success', 'Thank you for your review!');
    }
}
