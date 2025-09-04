<?php

namespace Tests\Feature;

use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SongApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);
        
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /** @test */
    public function it_can_get_top_songs_without_authentication()
    {
        Song::factory()->count(3)->create(['status' => 'approved']);
        Song::factory()->count(2)->create(['status' => 'pending']);

        $response = $this->getJson('/api/songs/top');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'title',
                            'youtube_id',
                            'youtube_url',
                            'views',
                            'thumbnail',
                            'status',
                            'status_label',
                            'formatted_views',
                            'created_at',
                            'updated_at',
                        ]
                    ]
                ]);

        $this->assertCount(3, $response->json('data'));
    }

    /** @test */
    public function it_can_get_paginated_songs_without_authentication()
    {
        Song::factory()->count(15)->create();

        $response = $this->getJson('/api/songs?page=1&per_page=10');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'title',
                            'youtube_id',
                            'youtube_url',
                            'views',
                            'thumbnail',
                            'status',
                            'status_label',
                            'formatted_views',
                            'created_at',
                            'updated_at',
                        ]
                    ],
                    'links',
                    'meta'
                ]);

        $this->assertCount(10, $response->json('data'));
    }

    /** @test */
    public function it_can_suggest_a_song_without_authentication()
    {
        $songData = [
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ];

        $response = $this->postJson('/api/songs/suggest', $songData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'title',
                        'youtube_id',
                        'youtube_url',
                        'views',
                        'thumbnail',
                        'status',
                        'status_label',
                        'formatted_views',
                        'created_at',
                        'updated_at',
                    ],
                    'message'
                ]);

        $this->assertEquals('Song suggested successfully', $response->json('message'));
        $this->assertEquals('pending', $response->json('data.status'));
    }

    /** @test */
    public function it_can_suggest_a_song_with_custom_title()
    {
        $songData = [
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'title' => 'Custom Song Title',
        ];

        $response = $this->postJson('/api/songs/suggest', $songData);

        $response->assertStatus(201);
        $this->assertEquals('Custom Song Title', $response->json('data.title'));
    }

    /** @test */
    public function it_validates_youtube_url_format()
    {
        $songData = [
            'youtube_url' => 'https://vimeo.com/123456',
        ];

        $response = $this->postJson('/api/songs/suggest', $songData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['youtube_url']);
    }

    /** @test */
    public function it_requires_authentication_for_admin_operations()
    {
        $song = Song::factory()->create();

        // Test approve without authentication
        $response = $this->postJson("/api/admin/songs/{$song->id}/approve");
        $response->assertStatus(401);

        // Test reject without authentication
        $response = $this->postJson("/api/admin/songs/{$song->id}/reject");
        $response->assertStatus(401);

        // Test update without authentication
        $response = $this->putJson("/api/admin/songs/{$song->id}", ['title' => 'Updated']);
        $response->assertStatus(401);

        // Test delete without authentication
        $response = $this->deleteJson("/api/admin/songs/{$song->id}");
        $response->assertStatus(401);
    }

    /** @test */
    public function it_can_approve_a_song_with_authentication()
    {
        $song = Song::factory()->create(['status' => 'pending']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson("/api/admin/songs/{$song->id}/approve");

        $response->assertStatus(200)
                ->assertJson(['message' => 'Song approved successfully']);

        $song->refresh();
        $this->assertEquals('approved', $song->status);
    }

    /** @test */
    public function it_can_reject_a_song_with_authentication()
    {
        $song = Song::factory()->create(['status' => 'pending']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson("/api/admin/songs/{$song->id}/reject");

        $response->assertStatus(200)
                ->assertJson(['message' => 'Song rejected successfully']);

        $song->refresh();
        $this->assertEquals('rejected', $song->status);
    }

    /** @test */
    public function it_can_update_a_song_with_authentication()
    {
        $song = Song::factory()->create(['title' => 'Original Title']);

        $updateData = [
            'title' => 'Updated Title',
            'status' => 'approved',
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->putJson("/api/admin/songs/{$song->id}", $updateData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'title',
                        'youtube_id',
                        'youtube_url',
                        'views',
                        'thumbnail',
                        'status',
                        'status_label',
                        'formatted_views',
                        'created_at',
                        'updated_at',
                    ]
                ]);

        $song->refresh();
        $this->assertEquals('Updated Title', $song->title);
        $this->assertEquals('approved', $song->status);
    }

    /** @test */
    public function it_can_delete_a_song_with_authentication()
    {
        $song = Song::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->deleteJson("/api/admin/songs/{$song->id}");

        $response->assertStatus(200)
                ->assertJson(['message' => 'Song deleted successfully']);

        $this->assertDatabaseMissing('songs', ['id' => $song->id]);
    }

    /** @test */
    public function it_can_get_pending_songs_with_authentication()
    {
        Song::factory()->count(3)->create(['status' => 'pending']);
        Song::factory()->count(2)->create(['status' => 'approved']);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/admin/songs/pending');

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data'));
    }

    /** @test */
    public function it_can_get_all_songs_with_authentication()
    {
        Song::factory()->count(5)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson('/api/admin/songs');

        $response->assertStatus(200);
        $this->assertCount(5, $response->json('data'));
    }

    /** @test */
    public function it_returns_404_for_nonexistent_song()
    {
        $nonExistentId = '00000000-0000-0000-0000-000000000000';

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->getJson("/api/admin/songs/{$nonExistentId}");

        $response->assertStatus(404);
    }
}
