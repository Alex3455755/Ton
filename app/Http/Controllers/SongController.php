<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $songs = Song::with(['artist', 'album', 'genre'])
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->genre_id, fn($q, $g) => $q->where('genre_id', $g))
            ->when($request->artist_id, fn($q, $a) => $q->where('artist_id', $a))
            ->latest()
            ->paginate(20);

        return response()->json($songs);
    }

    public function featured()
    {
        $songs = Song::with(['artist', 'album'])
            ->where('is_featured', true)
            ->orderByDesc('plays_count')
            ->limit(10)
            ->get();

        return response()->json($songs);
    }

    public function show(Song $song)
    {
        return response()->json($song->load(['artist', 'album', 'genre']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist_id' => ['required', 'exists:artists,id'],
            'album_id' => ['nullable', 'exists:albums,id'],
            'genre_id' => ['nullable', 'exists:genres,id'],
            'duration' => ['required', 'integer'],
            'file' => ['required', 'file', 'mimes:mp3,wav,ogg,flac', 'max:51200'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);

        $filePath = $request->file('file')->store('songs', 'public');
        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        $song = Song::create([
            'title' => $data['title'],
            'artist_id' => $data['artist_id'],
            'album_id' => $data['album_id'] ?? null,
            'genre_id' => $data['genre_id'] ?? null,
            'duration' => $data['duration'],
            'file_path' => $filePath,
            'cover_path' => $coverPath,
        ]);

        return response()->json($song->load(['artist', 'album', 'genre']), 201);
    }

    public function play(Song $song)
    {
        $song->incrementPlays();
        return response()->json(['plays_count' => $song->plays_count]);
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');

        $songs = Song::with(['artist', 'album'])
            ->where('title', 'like', "%$q%")
            ->limit(10)
            ->get();

        return response()->json($songs);
    }
}
