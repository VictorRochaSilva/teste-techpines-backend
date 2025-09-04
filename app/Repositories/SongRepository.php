<?php

namespace App\Repositories;

use App\Contracts\IReadableRepository;
use App\Contracts\IWritableRepository;
use App\Contracts\IApprovableRepository;
use App\Models\Song;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SongRepository implements IReadableRepository, IWritableRepository, IApprovableRepository
{
    public function findById(string $id): ?Song
    {
        return Song::find($id);
    }
    
    public function findByYoutubeId(string $youtubeId): ?Song
    {
        return Song::where('youtube_id', $youtubeId)->first();
    }
    
    public function getAll(): Collection
    {
        return Song::all();
    }
    
    public function getTopSongs(int $limit = 5): Collection
    {
        return Song::topSongs($limit)->get();
    }
    
    public function getPaginatedSongs(int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        return Song::approved()
            ->orderBy('views', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);
    }
    
    public function getPendingSongs(): Collection
    {
        return Song::pending()->get();
    }
    
    public function create(array $data): Song
    {
        return Song::create($data);
    }
    
    public function update(string $id, array $data): bool
    {
        $song = $this->findById($id);
        
        if (!$song) {
            return false;
        }
        
        return $song->update($data);
    }
    
    public function delete(string $id): bool
    {
        $song = $this->findById($id);
        
        if (!$song) {
            return false;
        }
        
        return $song->delete();
    }
    
    public function approve(string $id): bool
    {
        return $this->update($id, ['status' => 'approved']);
    }
    
    public function reject(string $id): bool
    {
        return $this->update($id, ['status' => 'rejected']);
    }
}
