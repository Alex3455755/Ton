<?php

namespace App\Http\Controllers;

use App\Models\Artist;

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
}
