<?php

namespace App\Services;

use App\Contracts\IReadableRepository;
use App\Contracts\IWritableRepository;
use App\Contracts\IApprovableRepository;
use App\Contracts\IYouTubeService;
use App\Models\Song;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SongService
{
    public function __construct(
        private IReadableRepository $readableRepository,
        private IWritableRepository $writableRepository,
        private IApprovableRepository $approvableRepository,
        private IYouTubeService $youTubeService,
    ) {}

    public function getTopSongs(int $limit = 5): Collection
    {
        return $this->readableRepository->getTopSongs($limit);
    }

    public function getPaginatedSongs(int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        return $this->readableRepository->getPaginatedSongs($page, $perPage);
    }

    public function getPendingSongs(): Collection
    {
        return $this->readableRepository->getPendingSongs();
    }

    public function findSong(string $id): ?Song
    {
        return $this->readableRepository->findById($id);
    }

    public function findByYoutubeId(string $youtubeId): ?Song
    {
        return $this->readableRepository->findByYoutubeId($youtubeId);
    }

    public function createSong(array $data): Song
    {
        return $this->writableRepository->create($data);
    }

    public function updateSong(string $id, array $data): bool
    {
        return $this->writableRepository->update($id, $data);
    }

    public function deleteSong(string $id): bool
    {
        return $this->writableRepository->delete($id);
    }

    public function approveSong(string $id): bool
    {
        return $this->approvableRepository->approve($id);
    }

    public function rejectSong(string $id): bool
    {
        return $this->approvableRepository->reject($id);
    }

    public function suggestSong(string $youtubeUrl, ?string $userId = null, ?string $customTitle = null): Song
    {
        $videoInfo = $this->youTubeService->getVideoInfo($youtubeUrl);
        
        $songData = [
            'title' => $customTitle ?? $videoInfo['title'],
            'youtube_id' => $videoInfo['youtube_id'],
            'youtube_url' => $youtubeUrl,
            'views' => $videoInfo['views'],
            'thumbnail' => $videoInfo['thumbnail'],
            'status' => 'pending',
            'user_id' => $userId,
        ];

        return $this->createSong($songData);
    }
}
