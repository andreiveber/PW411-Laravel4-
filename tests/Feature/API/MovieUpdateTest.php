<?php

namespace Tests\Feature\API;

use App\Models\Actor;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieUpdateTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Genre::factory()->count(3)->create();
        Movie::factory()->count(3)->create();
    }

    public function test_authenticated_user_can_update_movie()
    {
        $genre = Genre::factory()->create();
        $movie = Movie::factory()->create(['genre_id' => $genre->id]);
        $actor = Actor::factory()->create();

        $newData = [
            'title' => 'Updated Title',
            'genre_id' => $genre->id,
            'description' => 'New description',
            'start_age' => 12,
            'time' => 90,
            'issue' => 2025,
            'actors' => [$actor->id],
        ];

        $response = $this->actingAs($this->user, 'api')
                         ->putJson("/api/movies/{$movie->id}", $newData);

        $response->assertStatus(200);
        $response->assertJsonPath('data.title', 'Updated Title');
        $this->assertDatabaseHas('movies', ['id' => $movie->id, 'title' => 'Updated Title']);
    }

    
    public function test_update_fails_with_invalid_data()
    {
        $genre = Genre::factory()->create();
        $movie = Movie::factory()->create(['genre_id' => $genre->id]);

        $response = $this->actingAs($this->user, 'api')
                         ->putJson("/api/movies/{$movie->id}", ['title' => '']);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    public function test_unauthenticated_user_cannot_update_movie()
    {
        $movie = Movie::factory()->create();

        $response = $this->putJson("/api/movies/{$movie->id}", ['title' => 'New']);

        $response->assertStatus(401);
    }
}