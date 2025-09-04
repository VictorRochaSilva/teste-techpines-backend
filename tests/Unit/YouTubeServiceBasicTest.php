<?php

namespace Tests\Unit;

use App\Services\YouTubeService;
use GuzzleHttp\Client;
use Tests\TestCase;

class YouTubeServiceTest extends TestCase
{
    /** @test */
    public function it_can_extract_video_id_from_standard_youtube_url()
    {
        $youTubeService = new YouTubeService(new Client());
        
        $url = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';
        $videoId = $youTubeService->extractVideoId($url);
        
        $this->assertEquals('dQw4w9WgXcQ', $videoId);
    }

    /** @test */
    public function it_can_extract_video_id_from_short_youtube_url()
    {
        $youTubeService = new YouTubeService(new Client());
        
        $url = 'https://youtu.be/dQw4w9WgXcQ';
        $videoId = $youTubeService->extractVideoId($url);
        
        $this->assertEquals('dQw4w9WgXcQ', $videoId);
    }

    /** @test */
    public function it_returns_null_for_invalid_url()
    {
        $youTubeService = new YouTubeService(new Client());
        
        $url = 'https://vimeo.com/123456';
        $videoId = $youTubeService->extractVideoId($url);
        
        $this->assertNull($videoId);
    }

    /** @test */
    public function it_returns_null_for_empty_url()
    {
        $youTubeService = new YouTubeService(new Client());
        
        $url = '';
        $videoId = $youTubeService->extractVideoId($url);
        
        $this->assertNull($videoId);
    }
}
