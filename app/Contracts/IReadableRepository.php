<?php

namespace App\Contracts;

use App\Models\Song;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface IReadableRepository
{
    public function findById(string $id): ?Song;
    
    public function findByYoutubeId(string $youtubeId): ?Song;
    
    public function getAll(): Collection;
    
    public function getTopSongs(int $limit = 5): Collection;
    
    public function getPaginatedSongs(int $page = 1, int $perPage = 10): LengthAwarePaginator;
    
    public function getPendingSongs(): Collection;
}
