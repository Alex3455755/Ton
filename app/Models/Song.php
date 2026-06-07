<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist_id',
        'album_id',
        'genre_id',
        'file_path',
        'external_url',
        'source',
        'external_id',
        'cover_path',
        'duration',
        'plays_count',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'plays_count' => 'integer',
        'duration' => 'integer',
    ];

    protected $appends = ['cover_url', 'song_url'];

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover_path) return null;
        if (str_starts_with($this->cover_path, 'http')) return $this->cover_path;
        return asset('storage/' . $this->cover_path);
    }

    public function getSongUrlAttribute(): ?string
    {
        if ($this->external_url) return $this->external_url;
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function playlists()
    {
        return $this->belongsToMany(Playlist::class, 'playlist_songs')->withPivot('position')->withTimestamps();
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function incrementPlays()
    {
        $this->increment('plays_count');
    }
}
