<?php

namespace App\Services;

use App\Contracts\IYouTubeService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class YouTubeService implements IYouTubeService
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false,
        ]);
    }

    public function extractVideoId(string $url): ?string
    {
        $patterns = [
            '/youtube\.com\/watch\?v=([^&]+)/',
            '/youtu\.be\/([^?]+)/',
            '/youtube\.com\/embed\/([^?]+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    public function isValidUrl(string $url): bool
    {
        return $this->extractVideoId($url) !== null;
    }

    public function getVideoInfo(string $youtubeUrl): array
    {
        try {
            // Extrair video ID da URL
            $videoId = $this->extractVideoId($youtubeUrl);
            if (!$videoId) {
                throw new \Exception('Invalid YouTube URL');
            }
            
            // Primeiro, vamos tentar extrair informações básicas sem fazer scraping
            $title = "Música do YouTube"; // Título padrão
            $views = 0;
            
            // Tentar extrair título do HTML
            try {
                $url = "https://www.youtube.com/watch?v=" . $videoId;
                
                $response = $this->client->get($url, [
                    'headers' => [
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                        'Accept-Language' => 'pt-BR,pt;q=0.9,en;q=0.8',
                        'Accept-Encoding' => 'gzip, deflate, br',
                        'DNT' => '1',
                        'Connection' => 'keep-alive',
                        'Upgrade-Insecure-Requests' => '1',
                    ]
                ]);

                $html = $response->getBody()->getContents();

                // Múltiplas tentativas de extrair o título
                $titlePatterns = [
                    '/<title>(.+?) - YouTube<\/title>/',
                    '/<meta property="og:title" content="([^"]+)"/',
                    '/"title":"([^"]+)"/',
                    '/<h1[^>]*class="[^"]*title[^"]*"[^>]*>([^<]+)<\/h1>/',
                ];

                foreach ($titlePatterns as $pattern) {
                    if (preg_match($pattern, $html, $matches)) {
                        $title = html_entity_decode(trim($matches[1]), ENT_QUOTES);
                        if (!empty($title) && $title !== 'YouTube') {
                            break;
                        }
                    }
                }

                // Tentar extrair views
                $viewPatterns = [
                    '/"viewCount":\s*"(\d+)"/',
                    '/"viewCount"\s*:\s*{.*?"simpleText"\s*:\s*"([\d,\.]+)"/',
                    '/"viewCountText"\s*:\s*{.*?"simpleText"\s*:\s*"([\d,\.]+)"/',
                ];

                foreach ($viewPatterns as $pattern) {
                    if (preg_match($pattern, $html, $matches)) {
                        $views = (int)str_replace(['.', ','], '', $matches[1]);
                        if ($views > 0) {
                            break;
                        }
                    }
                }

            } catch (\Exception $e) {
                Log::warning('Could not extract video info from HTML: ' . $e->getMessage());
                // Continuar com valores padrão
            }

            // Se não conseguiu extrair título, usar um padrão
            if (empty($title) || $title === 'YouTube') {
                $title = "Música do YouTube - {$videoId}";
            }

            return [
                'title' => $title,
                'views' => $views,
                'youtube_id' => $videoId,
                'thumbnail' => "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg"
            ];

        } catch (GuzzleException $e) {
            Log::error('YouTube API Error: ' . $e->getMessage());
            throw new \Exception('Error accessing YouTube: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('YouTube Service Error: ' . $e->getMessage());
            throw $e;
        }
    }
}
