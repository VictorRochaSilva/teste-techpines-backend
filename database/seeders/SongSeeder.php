<?php

namespace Database\Seeders;

use App\Models\Song;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $songs = [
            [
                'title' => 'O Mineiro e o Italiano',
                'views' => 5200000,
                'youtube_id' => 's9kVG2ZaTS4',
                'thumbnail' => 'https://img.youtube.com/vi/s9kVG2ZaTS4/hqdefault.jpg',
                'status' => 'approved',
            ],
            [
                'title' => 'Pagode em Brasília',
                'views' => 5000000,
                'youtube_id' => 'lpGGNA6_920',
                'thumbnail' => 'https://img.youtube.com/vi/lpGGNA6_920/hqdefault.jpg',
                'status' => 'approved',
            ],
            [
                'title' => 'Rio de Lágrimas',
                'views' => 153000,
                'youtube_id' => 'FxXXvPL3JIg',
                'thumbnail' => 'https://img.youtube.com/vi/FxXXvPL3JIg/hqdefault.jpg',
                'status' => 'approved',
            ],
            [
                'title' => 'Tristeza do Jeca',
                'views' => 154000,
                'youtube_id' => 'tRQ2PWlCcZk',
                'thumbnail' => 'https://img.youtube.com/vi/tRQ2PWlCcZk/hqdefault.jpg',
                'status' => 'approved',
            ],
            [
                'title' => 'Terra roxa',
                'views' => 3300000,
                'youtube_id' => '4Nb89GFu2g4',
                'thumbnail' => 'https://img.youtube.com/vi/4Nb89GFu2g4/hqdefault.jpg',
                'status' => 'approved',
            ],
        ];

        foreach ($songs as $song) {
            Song::create($song);
        }
    }
}
