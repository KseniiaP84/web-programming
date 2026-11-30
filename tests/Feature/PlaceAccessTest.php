<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaceAccessTest extends TestCase
{
    use RefreshDatabase;

    // Перевірка отримання списку закладів
    public function test_places_list_is_returned(): void
    {
        Place::factory()->create();

        $response = $this->getJson('/places');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');
    }

    // Перевірка отримання конкретного закладу
    public function test_single_place_is_returned(): void
    {
        $place = Place::factory()->create();

        $response = $this->getJson('/places/' . $place->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $place->id);
    }

    // Перевірка створення закладу
    public function test_place_can_be_created_by_owner(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->withHeader(
            'X-Place-Owner-ID',
            (string) $user->id
        )->postJson('/places', [
            'name' => 'Міська бібліотека',
            'category_id' => $category->id,
            'address' => 'вул. Незалежності, 10',
            'city' => 'Івано-Франківськ',
            'accessibility_description' => 'Є пандус',
        ]);

        $response->assertStatus(201)
            ->assertHeader('X-Security-Policy', 'Owner-Verified')
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('places', [
            'name' => 'Міська бібліотека',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    }

    // Перевірка редагування закладу
    public function test_place_can_be_updated_by_owner(): void
    {
        $place = Place::factory()->create();

        $response = $this->withHeader(
            'X-Place-Owner-ID',
            (string) $place->user_id
        )->putJson('/places/' . $place->id, [
            'name' => 'Оновлена назва закладу',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'name' => 'Оновлена назва закладу',
        ]);
    }

    // Перевірка видалення закладу
    public function test_place_can_be_deleted_by_owner(): void
    {
        $place = Place::factory()->create();

        $response = $this->withHeader(
            'X-Place-Owner-ID',
            (string) $place->user_id
        )->deleteJson('/places/' . $place->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('places', [
            'id' => $place->id,
        ]);
    }

    // Перевірка блокування запиту без заголовка власника
    public function test_request_without_owner_header_is_blocked(): void
    {
        $response = $this->postJson('/places', []);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }
}
