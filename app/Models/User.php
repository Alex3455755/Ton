<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function playlists()
    {
        return $this->hasMany(Playlist::class);
    }

    public function favoriteSongs()
    {
        return $this->belongsToMany(Song::class, 'favorites')->withTimestamps();
    }

    public function wave()
    {
        return $this->hasOne(UserWave::class);
    }
}
