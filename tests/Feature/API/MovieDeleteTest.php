<?php

namespace Tests\Feature\API;

use App\Models\Actor;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_authenticated_user_can_delete_movie()
    {
        $genre = Genre::factory()->create();
        $movie = Movie::factory()->create(['genre_id' => $genre->id]);
        $actor = Actor::factory()->create();
        $movie->actors()->attach($actor);
        
        $response = $this->actingAs($this->user, 'api')
                         ->deleteJson("/api/movies/{$movie->id}");

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Фильм удалён']);
        $this->assertSoftDeleted('movies', ['id' => $movie->id]);
    }

    public function test_unauthenticated_user_cannot_delete_movie()
    {
        $movie = Movie::factory()->create();

        $response = $this->deleteJson("/api/movies/{$movie->id}");

        $response->assertStatus(401);
    }
}