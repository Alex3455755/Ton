<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\UserWave;
use Illuminate\Http\Request;

class WaveController extends Controller
{
    public function get(Request $request)
    {
        $user = $request->user();
        $wave = $user->wave ?? UserWave::create(['user_id' => $user->id]);

        $songs = $wave->getRecommendedSongs(30);

        if ($songs->isEmpty()) {
            $songs = Song::with(['artist', 'album'])
                ->inRandomOrder()
                ->limit(30)
                ->get();
        }

        return response()->json([
            'songs' => $songs,
            'wave' => $wave,
        ]);
    }

    public function recordPlay(Request $request)
    {
        $data = $request->validate([
            'song_id' => ['required', 'exists:songs,id'],
        ]);

        $user = $request->user();
        $wave = $user->wave ?? UserWave::create(['user_id' => $user->id]);

        $song = Song::find($data['song_id']);
        $playedIds = $wave->song_ids_played ?? [];

        if (!in_array($song->id, $playedIds)) {
            $playedIds[] = $song->id;
            if (count($playedIds) > 200) {
                $playedIds = array_slice($playedIds, -200);
            }
        }

        $genreIds = $wave->genre_ids ?? [];
        if ($song->genre_id && !in_array($song->genre_id, $genreIds)) {
            $genreIds[] = $song->genre_id;
        }

        $artistIds = $wave->artist_ids ?? [];
        if ($song->artist_id && !in_array($song->artist_id, $artistIds)) {
            $artistIds[] = $song->artist_id;
        }

        $wave->update([
            'song_ids_played' => $playedIds,
            'genre_ids' => $genreIds,
            'artist_ids' => $artistIds,
        ]);

        return response()->json(['message' => 'ok']);
    }

    public function refresh(Request $request)
    {
        $user = $request->user();
        $wave = $user->wave;

        if ($wave) {
            $wave->update(['song_ids_played' => []]);
        }

        return $this->get($request);
    }
}
