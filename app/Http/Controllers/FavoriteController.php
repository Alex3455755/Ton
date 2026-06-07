<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $songs = $request->user()->favoriteSongs()->with(['artist', 'album'])->get();
        return response()->json($songs);
    }

    public function toggle(Request $request, Song $song)
    {
        $user = $request->user();

        if ($user->favoriteSongs()->where('song_id', $song->id)->exists()) {
            $user->favoriteSongs()->detach($song->id);
            return response()->json(['liked' => false]);
        }

        $user->favoriteSongs()->attach($song->id);
        return response()->json(['liked' => true]);
    }

    public function check(Request $request, Song $song)
    {
        $liked = $request->user()->favoriteSongs()->where('song_id', $song->id)->exists();
        return response()->json(['liked' => $liked]);
    }
}
