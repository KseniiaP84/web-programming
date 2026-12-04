<?php

declare(strict_types=1);

namespace Tests\Feature\Lab7;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
