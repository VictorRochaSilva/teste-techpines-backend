<?php

namespace App\Contracts;

interface IYouTubeService
{
    public function extractVideoId(string $url): ?string;
    public function getVideoInfo(string $videoId): array;
}
