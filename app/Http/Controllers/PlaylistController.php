<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        $playlists = Playlist::with(['user', 'songs.artist'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($playlists);
    }

    public function featured()
    {
        $playlists = Playlist::with(['songs' => fn($q) => $q->limit(4), 'songs.artist'])
            ->where('is_featured', true)
            ->where('is_public', true)
            ->latest()
            ->limit(8)
            ->get();

        return response()->json($playlists);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_public' => ['boolean'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);

        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        $playlist = Playlist::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'user_id' => $request->user()->id,
            'is_public' => $data['is_public'] ?? false,
            'cover_path' => $coverPath,
            'type' => 'user',
        ]);

        return response()->json($playlist->load(['songs']), 201);
    }

    public function show(Playlist $playlist)
    {
        if (!$playlist->is_public && $playlist->user_id !== auth()->id()) {
            return response()->json(['message' => 'Нет доступа'], 403);
        }

        return response()->json($playlist->load(['user', 'songs.artist', 'songs.album']));
    }

    public function update(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Нет доступа'], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $playlist->update($data);

        return response()->json($playlist->load(['songs']));
    }

    public function destroy(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Нет доступа'], 403);
        }

        $playlist->delete();
        return response()->json(['message' => 'Плейлист удалён']);
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Нет доступа'], 403);
        }

        $data = $request->validate(['song_id' => ['required', 'exists:songs,id']]);

        if ($playlist->songs()->where('song_id', $data['song_id'])->exists()) {
            return response()->json(['message' => 'Трек уже в плейлисте'], 422);
        }

        $position = $playlist->songs()->count() + 1;
        $playlist->songs()->attach($data['song_id'], ['position' => $position]);

        return response()->json($playlist->load(['songs.artist']));
    }

    public function removeSong(Request $request, Playlist $playlist, int $songId)
    {
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Нет доступа'], 403);
        }

        $playlist->songs()->detach($songId);
        return response()->json($playlist->load(['songs.artist']));
    }
}
