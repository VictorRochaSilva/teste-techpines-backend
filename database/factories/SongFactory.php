<?php

namespace Database\Factories;

use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Song>
 */
class SongFactory extends Factory
{
    protected $model = Song::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $youtubeId = $this->faker->regexify('[a-zA-Z0-9_-]{11}');
        
        return [
            'id' => Str::uuid(),
            'title' => $this->faker->sentence(3),
            'youtube_id' => $youtubeId,
            'youtube_url' => "https://www.youtube.com/watch?v={$youtubeId}",
            'views' => $this->faker->numberBetween(100, 1000000),
            'thumbnail' => "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg",
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'user_id' => $this->faker->optional(0.7)->passthrough(User::factory()),
        ];
    }

    /**
     * Indicate that the song is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indicate that the song is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    /**
     * Indicate that the song is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Indicate that the song has no user (suggested anonymously).
     */
    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
        ]);
    }
}
