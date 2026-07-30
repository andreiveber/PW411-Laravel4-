<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreUpdateTest extends TestCase
{
    use RefreshDatabase;

    //**Тест: администратор может обновить жанр
    public function test_admin_can_update_genre()
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        $genre = Genre::factory()->create([
            'name' => 'Старое название',
            'description' => 'Старое описание',
        ]);

        $newData = [
            'name' => 'Новое название',
            'description' => 'Новое описание',
            'is_active' => false,
        ];

        $response = $this->put(route('genres.update', $genre), $newData);

        $response->assertRedirect(route('genres.show', $genre));

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
            'name' => 'Новое название',
            'description' => 'Новое описание',
            'is_active' => 0,
        ]);
    }

    //Тест: валидация – поле name обязательно
    public function test_update_fails_without_name()
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        $genre = Genre::factory()->create();

        $response = $this->put(route('genres.update', $genre), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
        $response->assertRedirect(); 
    }

    //Тест: обычный пользователь не может обновить жанр (403)
    public function test_non_admin_cannot_update_genre()
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user);

        $genre = Genre::factory()->create();

        $response = $this->put(route('genres.update', $genre), [
            'name' => 'Попытка взлома',
        ]);

        $response->assertStatus(403);
    }
}