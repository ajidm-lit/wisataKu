<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'address' => ['required', 'string', 'max:255'],
            'ticket_price' => ['required', 'integer', 'min:0'],
            'trek_length' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'description' => ['required', 'string', 'min:10'],
        ]);

        $data['image'] = $request->file('image')->store('destinations', 'public');

        Destination::create($data);

        return redirect()->route('home')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()->route('home')->with('success', 'Destinasi berhasil dihapus.');
    }
}
