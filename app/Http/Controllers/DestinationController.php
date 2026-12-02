<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::withVotes()
            ->orderByDesc('likes_count')
            ->orderBy('dislikes_count')
            ->latest()
            ->paginate(9);

        return view('destinations.index', compact('destinations'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $destinations = Destination::withVotes()
            ->search($q)
            ->orderByDesc('likes_count')
            ->orderBy('dislikes_count')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('destinations.search', compact('destinations', 'q'));
    }

    public function show(Destination $destination)
    {
        $destination = Destination::withVotes()->findOrFail($destination->id);

        $reviews = $destination->reviews()->with('user')->latest()->get();

        $myReaction = auth()->check()
            ? $destination->reactions()->where('user_id', auth()->id())->value('type')
            : null;

        return view('destinations.show', compact('destination', 'reviews', 'myReaction'));
    }
}
