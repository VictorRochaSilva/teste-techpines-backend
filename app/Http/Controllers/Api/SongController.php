<?php

namespace App\Http\Controllers\Api;

use App\Services\SongService;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuggestSongRequest;
use App\Http\Requests\CreateSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Http\Resources\SongResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function __construct(
        private SongService $songService
    ) {}

    /**
     * Get top 5 songs
     */
    public function topSongs(): JsonResponse
    {
        $songs = $this->songService->getTopSongs(5);
        
        return response()->json([
            'data' => SongResource::collection($songs),
            'message' => 'Top 5 songs retrieved successfully'
        ]);
    }

    /**
     * Get paginated songs
     */
    public function index(Request $request): JsonResponse
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $songs = $this->songService->getPaginatedSongs($page, $perPage);
        
        return response()->json([
            'data' => SongResource::collection($songs->items()),
            'pagination' => [
                'current_page' => $songs->currentPage(),
                'last_page' => $songs->lastPage(),
                'per_page' => $songs->perPage(),
                'total' => $songs->total(),
            ],
            'message' => 'Songs retrieved successfully'
        ]);
    }

    /**
     * Suggest a new song
     */
    public function suggest(SuggestSongRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $song = $this->songService->suggestSong(
                $validated['youtube_url'],
                $request->user()?->id,
                $validated['title'] ?? null
            );

            return response()->json([
                'data' => new SongResource($song),
                'message' => 'Song suggested successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing your request'
            ], 500);
        }
    }

    /**
     * Get pending songs (admin only)
     */
    public function pendingSongs(): JsonResponse
    {
        $songs = $this->songService->getPendingSongs();
        
        return response()->json([
            'data' => SongResource::collection($songs),
            'message' => 'Pending songs retrieved successfully'
        ]);
    }

    /**
     * Approve a song (admin only)
     */
    public function approve(string $song): JsonResponse
    {
        try {
            $this->songService->approveSong($song);
            
            return response()->json([
                'message' => 'Song approved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Reject a song (admin only)
     */
    public function reject(string $song): JsonResponse
    {
        try {
            $this->songService->rejectSong($song);
            
            return response()->json([
                'message' => 'Song rejected successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Store a newly created resource in storage (admin only)
     */
    public function store(CreateSongRequest $request): JsonResponse
    {
        try {
            $song = $this->songService->createSong([
                ...$request->validated(),
                'user_id' => $request->user()->id,
            ]);

            return response()->json([
                'data' => new SongResource($song),
                'message' => 'Song created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while creating the song'
            ], 500);
        }
    }

    /**
     * Display the specified resource
     */
    public function show(string $id): JsonResponse
    {
        $song = $this->songService->findSong($id);
        
        if (!$song) {
            return response()->json([
                'message' => 'Song not found'
            ], 404);
        }

        return response()->json([
            'data' => new SongResource($song),
            'message' => 'Song retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage (admin only)
     */
    public function update(UpdateSongRequest $request, string $id): JsonResponse
    {
        try {
            $this->songService->updateSong($id, $request->validated());

            return response()->json([
                'message' => 'Song updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage (admin only)
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->songService->deleteSong($id);
            
            return response()->json([
                'message' => 'Song deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Extract video ID from YouTube URL
     */
    private function extractVideoId(string $url): string
    {
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/', $url, $matches);
        return $matches[1] ?? '';
    }
}