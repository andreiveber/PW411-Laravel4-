<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreDeleteTest extends TestCase
{
    use RefreshDatabase;

    //Тест: администратор может удалить жанр (без фильмов)
    public function test_admin_can_delete_genre_without_movies()
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        $genre = Genre::factory()->create([
            'slug' => 'test-slug',
        ]);

        $response = $this->delete(route('genres.destroy', $genre->slug));

        $response->assertRedirect(route('genres.index'));

        $this->assertDatabaseMissing('genres', ['id' => $genre->id]);
    }

    //Тест: при удалении жанра удаляются все связанные фильмы и их актёры
    public function test_deleting_genre_deletes_related_movies_and_actors()
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        $genre = Genre::factory()->create(['slug' => 'genre-with-movies']);

        $movie = Movie::factory()->create(['genre_id' => $genre->id]);

        $actor = \App\Models\Actor::factory()->create();
        $movie->actors()->attach($actor);

        $response = $this->delete(route('genres.destroy', $genre->slug));

        $response->assertRedirect(route('genres.index'));

        $this->assertDatabaseMissing('genres', ['id' => $genre->id]);

        $this->assertDatabaseMissing('movies', ['id' => $movie->id]);

        $this->assertDatabaseMissing('actor_movie', ['movie_id' => $movie->id]);

        $this->assertDatabaseHas('actors', ['id' => $actor->id]);
    }

    //Тест: обычный пользователь не может удалить жанр 

    public function test_non_admin_cannot_delete_genre()
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user);

        $genre = Genre::factory()->create(['slug' => 'secret']);

        $response = $this->delete(route('genres.destroy', $genre->slug));

        $response->assertStatus(403);
    }
}