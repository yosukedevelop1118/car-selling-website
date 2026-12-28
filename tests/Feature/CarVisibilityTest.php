<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarFeatures;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_a_published_car(): void
    {
        $car = Car::factory()->published()->create();

        CarFeatures::factory()->for($car)->create();

        $this->get(route('car.show', $car))
            ->assertOk()
            ->assertSee($car->vin);
    }

    public function test_guest_cannot_view_an_unpublished_car(): void
    {
        $car = Car::factory()->unpublished()->create();

        CarFeatures::factory()->for($car)->create();

        $this->get(route('car.show', $car))
            ->assertNotFound();
    }

    public function test_home_only_contains_published_cars(): void
    {
        $publishedCar = Car::factory()->published()->create();
        $unpublishedCar = Car::factory()->unpublished()->create();

        $this->get('/')
            ->assertOk()
            ->assertViewHas('cars', function ($cars) use ($publishedCar, $unpublishedCar) {
                return $cars->contains('id', $publishedCar->id)
                    && ! $cars->contains('id', $unpublishedCar->id);
            });
    }

    public function test_search_only_contains_published_cars(): void
    {
        $publishedCar = Car::factory()->published()->create();
        $unpublishedCar = Car::factory()->unpublished()->create();

        $this->get(route('car.search'))
            ->assertOk()
            ->assertViewHas('cars', function ($cars) use ($publishedCar, $unpublishedCar) {
                return $cars->contains('id', $publishedCar->id)
                    && ! $cars->contains('id', $unpublishedCar->id);
            });
    }
}