<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_and_remove_a_car_from_watchlist(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->published()->create();

        $this->actingAs($user)
            ->from(route('car.show', $car))
            ->post(route('car.watchlist.toggle', $car))
            ->assertRedirect(route('car.show', $car));

        $this->assertDatabaseHas('favourite_cars', [
            'user_id' => $user->id,
            'car_id' => $car->id,
        ]);

        $this->actingAs($user)
            ->from(route('car.show', $car))
            ->post(route('car.watchlist.toggle', $car))
            ->assertRedirect(route('car.show', $car));

        $this->assertDatabaseMissing('favourite_cars', [
            'user_id' => $user->id,
            'car_id' => $car->id,
        ]);
    }

    public function test_user_cannot_add_an_unpublished_car_to_watchlist(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->unpublished()->create();

        $this->actingAs($user)
            ->post(route('car.watchlist.toggle', $car))
            ->assertNotFound();

        $this->assertDatabaseMissing('favourite_cars', [
            'user_id' => $user->id,
            'car_id' => $car->id,
        ]);
    }

    public function test_signup_rejects_a_duplicate_phone_number(): void
    {
        $existingUser = User::factory()->create([
            'phone' => '09012345678',
        ]);

        $this->from(route('signup'))
            ->post(route('signup.store'), [
                'first_name' => 'Yosuke',
                'last_name' => 'Shinohara',
                'email' => 'new-user@example.com',
                'phone' => $existingUser->phone,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('signup'))
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'new-user@example.com',
        ]);
    }

    public function test_car_store_rejects_missing_required_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('car.create'))
            ->post(route('car.store'), [])
            ->assertRedirect(route('car.create'))
            ->assertSessionHasErrors([
                'maker_id',
                'model_id',
                'year',
                'price',
                'vin',
            ]);

        $this->assertDatabaseCount('cars', 0);
    }
}