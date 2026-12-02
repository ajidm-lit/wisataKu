<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Reaction;
use Illuminate\Http\Request;

class ReactionController extends Controller
{
    public function store(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'type' => ['required', 'in:like,dislike'],
        ]);

        $existing = Reaction::where('user_id', $request->user()->id)
            ->where('destination_id', $destination->id)
            ->first();

        if ($existing && $existing->type === $data['type']) {
            $existing->delete();
        } elseif ($existing) {
            $existing->update(['type' => $data['type']]);
        } else {
            Reaction::create([
                'user_id' => $request->user()->id,
                'destination_id' => $destination->id,
                'type' => $data['type'],
            ]);
        }

        return back();
    }
}
