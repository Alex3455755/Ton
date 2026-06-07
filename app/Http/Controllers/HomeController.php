<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\Song;

class HomeController extends Controller
{
    public function index()
    {
        return response()->json([
            'featured_playlists' => Playlist::with(['songs' => fn($q) => $q->limit(1), 'songs.artist'])
                ->where('is_featured', true)
                ->where('is_public', true)
                ->limit(6)
                ->get(),

            'new_releases' => Song::with(['artist', 'album'])
                ->latest()
                ->limit(10)
                ->get(),

            'popular_songs' => Song::with(['artist', 'album'])
                ->orderByDesc('plays_count')
                ->limit(10)
                ->get(),

            'genres' => Genre::all(),

            'featured_artists' => Artist::withCount('songs')
                ->where('is_verified', true)
                ->limit(6)
                ->get(),
        ]);
    }
}
