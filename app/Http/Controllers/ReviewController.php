<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Review::create([
            'user_id' => $request->user()->id,
            'destination_id' => $destination->id,
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Review kamu sudah terkirim.');
    }
}
