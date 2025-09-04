<?php

namespace App\Providers;

use App\Contracts\IReadableRepository;
use App\Contracts\IWritableRepository;
use App\Contracts\IApprovableRepository;
use App\Contracts\IYouTubeService;
use App\Services\SongService;
use App\Repositories\SongRepository;
use App\Services\YouTubeService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind Repository Interfaces
        $this->app->bind(IReadableRepository::class, SongRepository::class);
        $this->app->bind(IWritableRepository::class, SongRepository::class);
        $this->app->bind(IApprovableRepository::class, SongRepository::class);
        
        // Bind Services
        $this->app->bind(IYouTubeService::class, YouTubeService::class);
        $this->app->bind(SongService::class, SongService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
