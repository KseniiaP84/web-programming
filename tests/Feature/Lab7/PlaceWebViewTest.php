<?php

declare(strict_types=1);

namespace Tests\Feature\Lab7;

use App\Jobs\SendPlaceCreatedNotificationJob;
use App\Models\Category;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PlaceWebViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_places_catalog_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('lab7.places.index'));

        $response->assertOk();
        $response->assertSee('Каталог доступних закладів');
    }

    public function test_create_place_page_is_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('lab7.places.create'));

        $response->assertOk();
        $response->assertSee('Додати новий заклад');
        $response->assertSee('Особливості доступності');
    }

    public function test_place_creation_requires_valid_data(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->from(route('lab7.places.create'))
            ->post(route('lab7.places.store'), []);

        $response->assertRedirect(route('lab7.places.create'));
        $response->assertSessionHasErrors([
            'name',
            'category_id',
            'address',
            'city',
            'accessibility_description',
        ]);
    }

    public function test_place_can_be_created_through_web(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user);

        $response = $this->post(route('lab7.places.store'), [
            'name' => 'Міська бібліотека',
            'category_id' => $category->id,
            'address' => 'вул. Незалежності, 10',
            'city' => 'Івано-Франківськ',
            'accessibility_description' => 'Є пандус',
        ]);

        $place = Place::where('name', 'Міська бібліотека')->first();

        $response->assertRedirect(route('lab7.places.show', $place));

        $this->assertDatabaseHas('places', [
            'name' => 'Міська бібліотека',
            'user_id' => $user->id,
            'category_id' => $category->id,
            'status' => 'pending',
        ]);

        Queue::assertPushed(SendPlaceCreatedNotificationJob::class);
    }

    public function test_place_can_be_updated_through_web(): void
    {
        $user = User::factory()->create();
        $place = Place::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->put(
            route('lab7.places.update', $place),
            [
                'name' => 'Оновлена назва закладу',
            ]
        );

        $response->assertRedirect(
            route('lab7.places.show', $place)
        );

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'name' => 'Оновлена назва закладу',
        ]);
    }

    public function test_place_can_be_deleted_through_web(): void
    {
        $user = User::factory()->create();

        $place = Place::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->delete(
            route('lab7.places.destroy', $place)
        );

        $response->assertRedirect(route('lab7.places.index'));

        $this->assertDatabaseMissing('places', [
            'id' => $place->id,
        ]);
    }
}
