<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImportController extends Controller
{
    // iTunes Search API — no key needed
    public function searchItunes(Request $request)
    {
        $q = $request->get('q', '');
        $limit = min((int) $request->get('limit', 20), 50);

        $response = Http::timeout(10)->get('https://itunes.apple.com/search', [
            'term'       => $q,
            'media'      => 'music',
            'entity'     => 'song',
            'limit'      => $limit,
            'country'    => 'US',
        ]);

        if (!$response->ok()) {
            return response()->json(['results' => []]);
        }

        $results = collect($response->json('results', []))
            ->filter(fn($item) => !empty($item['previewUrl']))
            ->map(fn($item) => [
                'external_id'  => (string) $item['trackId'],
                'source'       => 'itunes',
                'title'        => $item['trackName'],
                'artist_name'  => $item['artistName'],
                'album_name'   => $item['collectionName'] ?? null,
                'cover_url'    => str_replace('100x100', '300x300', $item['artworkUrl100'] ?? ''),
                'preview_url'  => $item['previewUrl'],
                'duration'     => (int) round(($item['trackTimeMillis'] ?? 0) / 1000),
                'genre'        => $item['primaryGenreName'] ?? null,
                'already_imported' => Song::where('external_id', (string) $item['trackId'])
                    ->where('source', 'itunes')->exists(),
            ])
            ->values();

        return response()->json(['results' => $results]);
    }

    // Jamendo API — free key required
    public function searchJamendo(Request $request)
    {
        $clientId = config('services.jamendo.client_id');
        if (!$clientId) {
            return response()->json(['error' => 'Jamendo API key not configured', 'results' => []], 422);
        }

        $q = $request->get('q', '');
        $limit = min((int) $request->get('limit', 20), 50);

        $response = Http::timeout(10)->get('https://api.jamendo.com/v3.0/tracks', [
            'client_id'    => $clientId,
            'format'       => 'json',
            'limit'        => $limit,
            'search'       => $q,
            'include'      => 'musicinfo',
            'audioformat'  => 'mp32',
            'imagesize'    => '300',
        ]);

        if (!$response->ok()) {
            return response()->json(['results' => []]);
        }

        $results = collect($response->json('results', []))
            ->filter(fn($item) => !empty($item['audio']))
            ->map(fn($item) => [
                'external_id'  => (string) $item['id'],
                'source'       => 'jamendo',
                'title'        => $item['name'],
                'artist_name'  => $item['artist_name'],
                'album_name'   => $item['album_name'] ?? null,
                'cover_url'    => $item['image'] ?? null,
                'preview_url'  => $item['audio'],
                'duration'     => (int) ($item['duration'] ?? 0),
                'genre'        => $item['musicinfo']['tags']['genres'][0] ?? null,
                'already_imported' => Song::where('external_id', (string) $item['id'])
                    ->where('source', 'jamendo')->exists(),
            ])
            ->values();

        return response()->json(['results' => $results]);
    }

    // Import a track from iTunes or Jamendo into TON library
    public function import(Request $request)
    {
        $data = $request->validate([
            'external_id'  => ['required', 'string'],
            'source'       => ['required', 'in:itunes,jamendo'],
            'title'        => ['required', 'string', 'max:255'],
            'artist_name'  => ['required', 'string', 'max:255'],
            'album_name'   => ['nullable', 'string', 'max:255'],
            'cover_url'    => ['nullable', 'string'],
            'preview_url'  => ['required', 'string'],
            'duration'     => ['integer'],
            'genre'        => ['nullable', 'string'],
        ]);

        // Already imported?
        $existing = Song::where('external_id', $data['external_id'])
            ->where('source', $data['source'])->first();

        if ($existing) {
            return response()->json($existing->load(['artist', 'album']));
        }

        // Find or create artist
        $artist = Artist::firstOrCreate(
            ['name' => $data['artist_name']],
            ['is_verified' => false]
        );

        // Find or create genre
        $genre = null;
        if (!empty($data['genre'])) {
            $genre = Genre::firstOrCreate(
                ['name' => $data['genre']],
                ['slug' => \Str::slug($data['genre']), 'color' => $this->genreColor($data['genre'])]
            );
        }

        $song = Song::create([
            'title'        => $data['title'],
            'artist_id'    => $artist->id,
            'genre_id'     => $genre?->id,
            'external_url' => $data['preview_url'],
            'external_id'  => $data['external_id'],
            'source'       => $data['source'],
            'cover_path'   => $data['cover_url'] ?? null,
            'duration'     => $data['duration'] ?? 0,
            'file_path'    => '',
        ]);

        return response()->json($song->load(['artist', 'album']), 201);
    }

    private function genreColor(string $genre): string
    {
        $colors = [
            'pop' => '#F54B64', 'rock' => '#E84545', 'hip' => '#F78361',
            'electronic' => '#9B59B6', 'jazz' => '#3498DB', 'classical' => '#27AE60',
            'r&b' => '#E67E22', 'indie' => '#1ABC9C', 'country' => '#F39C12',
            'metal' => '#95A5A6', 'folk' => '#8E44AD', 'latin' => '#E74C3C',
        ];
        $lower = strtolower($genre);
        foreach ($colors as $key => $color) {
            if (str_contains($lower, $key)) return $color;
        }
        return '#' . substr(md5($genre), 0, 6);
    }
}
