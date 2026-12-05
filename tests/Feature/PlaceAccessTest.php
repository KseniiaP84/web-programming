<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendPlaceCreatedNotificationJob;
use App\Models\Category;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlaceAccessTest extends TestCase
{
    use RefreshDatabase;

    // Перевірка отримання списку закладів
    public function test_places_list_is_returned(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Place::factory()->create();

        $response = $this->getJson('/api/v1/places');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');
    }

    // Перевірка отримання конкретного закладу
    public function test_single_place_is_returned(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson('/api/v1/places/'.$place->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $place->id);
    }

    // Перевірка створення закладу
    public function test_place_can_be_created_by_owner(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/places', [
            'name' => 'Міська бібліотека',
            'category_id' => $category->id,
            'address' => 'вул. Незалежності, 10',
            'city' => 'Івано-Франківськ',
            'accessibility_description' => 'Є пандус',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('places', [
            'name' => 'Міська бібліотека',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        Queue::assertPushed(SendPlaceCreatedNotificationJob::class);
    }

    // Перевірка редагування закладу власником
    public function test_place_can_be_updated_by_owner(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs($place->user);

        $response = $this->putJson('/api/v1/places/'.$place->id, [
            'name' => 'Оновлена назва закладу',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'name' => 'Оновлена назва закладу',
        ]);
    }

    // Перевірка заборони редагування чужого закладу
    public function test_place_cannot_be_updated_by_another_user(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->putJson('/api/v1/places/'.$place->id, [
            'name' => 'Чужа назва',
        ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('places', [
            'id' => $place->id,
            'name' => 'Чужа назва',
        ]);
    }

    // Перевірка видалення закладу власником
    public function test_place_can_be_deleted_by_owner(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs($place->user);

        $response = $this->deleteJson('/api/v1/places/'.$place->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('places', [
            'id' => $place->id,
        ]);
    }

    // Перевірка заборони видалення чужого закладу
    public function test_place_cannot_be_deleted_by_another_user(): void
    {
        $place = Place::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->deleteJson('/api/v1/places/'.$place->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
        ]);
    }

    // Перевірка блокування неавтентифікованого запиту
    public function test_unauthenticated_request_is_blocked(): void
    {
        $response = $this->postJson('/api/v1/places', []);

        $response->assertUnauthorized();
    }
}
