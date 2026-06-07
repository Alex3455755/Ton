<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'TON Admin',
            'email' => 'admin@ton.music',
            'password' => Hash::make('password'),
        ]);

        $genres = collect([
            ['name' => 'Поп', 'slug' => 'pop', 'color' => '#F54B64'],
            ['name' => 'Рок', 'slug' => 'rock', 'color' => '#E84545'],
            ['name' => 'Hip-Hop', 'slug' => 'hiphop', 'color' => '#F78361'],
            ['name' => 'Электронная', 'slug' => 'electronic', 'color' => '#9B59B6'],
            ['name' => 'Джаз', 'slug' => 'jazz', 'color' => '#3498DB'],
            ['name' => 'Классика', 'slug' => 'classical', 'color' => '#27AE60'],
            ['name' => 'R&B', 'slug' => 'rnb', 'color' => '#E67E22'],
            ['name' => 'Инди', 'slug' => 'indie', 'color' => '#1ABC9C'],
        ])->map(fn($g) => Genre::create($g));

        $artistsData = [
            ['name' => 'The Midnight', 'bio' => 'Synthwave duo from Los Angeles', 'is_verified' => true],
            ['name' => 'Weeknd', 'bio' => 'Canadian singer and songwriter', 'is_verified' => true],
            ['name' => 'Daft Punk', 'bio' => 'French electronic music duo', 'is_verified' => true],
            ['name' => 'Billie Eilish', 'bio' => 'American singer-songwriter', 'is_verified' => true],
            ['name' => 'Arctic Monkeys', 'bio' => 'English rock band', 'is_verified' => true],
            ['name' => 'Kendrick Lamar', 'bio' => 'American rapper', 'is_verified' => true],
        ];

        $artists = collect($artistsData)->map(fn($a) => Artist::create($a));

        $songsData = [
            ['title' => 'Los Angeles', 'artist' => 0, 'genre' => 3, 'duration' => 245],
            ['title' => 'Sunset', 'artist' => 0, 'genre' => 3, 'duration' => 198],
            ['title' => 'Endless Summer', 'artist' => 0, 'genre' => 3, 'duration' => 312],
            ['title' => 'Blinding Lights', 'artist' => 1, 'genre' => 0, 'duration' => 200],
            ['title' => 'Save Your Tears', 'artist' => 1, 'genre' => 0, 'duration' => 215],
            ['title' => 'Starboy', 'artist' => 1, 'genre' => 0, 'duration' => 230],
            ['title' => 'Get Lucky', 'artist' => 2, 'genre' => 3, 'duration' => 248],
            ['title' => 'Around the World', 'artist' => 2, 'genre' => 3, 'duration' => 428],
            ['title' => 'Harder Better Faster', 'artist' => 2, 'genre' => 3, 'duration' => 224],
            ['title' => 'Bad Guy', 'artist' => 3, 'genre' => 0, 'duration' => 194],
            ['title' => 'Happier Than Ever', 'artist' => 3, 'genre' => 0, 'duration' => 295],
            ['title' => 'Do I Wanna Know?', 'artist' => 4, 'genre' => 1, 'duration' => 272],
            ['title' => 'R U Mine?', 'artist' => 4, 'genre' => 1, 'duration' => 200],
            ['title' => 'HUMBLE.', 'artist' => 5, 'genre' => 2, 'duration' => 177],
            ['title' => 'LOYALTY.', 'artist' => 5, 'genre' => 2, 'duration' => 231],
        ];

        $songs = collect($songsData)->map(function ($s, $i) use ($artists, $genres) {
            return Song::create([
                'title' => $s['title'],
                'artist_id' => $artists[$s['artist']]->id,
                'genre_id' => $genres[$s['genre']]->id,
                'file_path' => 'songs/placeholder.mp3',
                'cover_path' => null,
                'duration' => $s['duration'],
                'plays_count' => rand(1000, 999999),
                'is_featured' => $i < 6,
            ]);
        });

        $playlistsData = [
            ['name' => 'Лучшие хиты', 'description' => 'Самые популярные треки прямо сейчас'],
            ['name' => 'Ночная волна', 'description' => 'Музыка для вечерних прогулок'],
            ['name' => 'Энергия утра', 'description' => 'Заряди себя с утра'],
            ['name' => 'Расслабься', 'description' => 'Спокойная музыка для отдыха'],
            ['name' => 'Рабочий фокус', 'description' => 'Музыка для концентрации'],
            ['name' => 'Хиты 2020-х', 'description' => 'Лучшее десятилетия'],
        ];

        foreach ($playlistsData as $pData) {
            $playlist = Playlist::create([
                'name' => $pData['name'],
                'description' => $pData['description'],
                'user_id' => $admin->id,
                'is_public' => true,
                'is_featured' => true,
                'type' => 'editorial',
            ]);

            $selectedSongs = $songs->random(min(5, $songs->count()));
            foreach ($selectedSongs as $i => $song) {
                $playlist->songs()->attach($song->id, ['position' => $i + 1]);
            }
        }
    }
}
