<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserWave extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'genre_ids', 'artist_ids', 'song_ids_played'];

    protected $casts = [
        'genre_ids' => 'array',
        'artist_ids' => 'array',
        'song_ids_played' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRecommendedSongs(int $limit = 20)
    {
        $genreIds = $this->genre_ids ?? [];
        $artistIds = $this->artist_ids ?? [];
        $playedIds = $this->song_ids_played ?? [];

        $query = Song::with(['artist', 'album'])
            ->whereNotIn('id', $playedIds);

        if (!empty($genreIds) || !empty($artistIds)) {
            $query->where(function ($q) use ($genreIds, $artistIds) {
                if (!empty($genreIds)) {
                    $q->orWhereIn('genre_id', $genreIds);
                }
                if (!empty($artistIds)) {
                    $q->orWhereIn('artist_id', $artistIds);
                }
            });
        }

        return $query->inRandomOrder()->limit($limit)->get();
    }
}
