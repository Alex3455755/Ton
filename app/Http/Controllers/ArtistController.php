<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        return response()->json(Artist::withCount('songs')->get());
    }

    public function show(Artist $artist)
    {
        return response()->json($artist->load(['songs.album', 'albums']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
        ]);

        $artist = Artist::create($data);
        return response()->json($artist, 201);
    }
}
