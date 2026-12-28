<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarFeatures;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_opening_car_create_page(): void
    {
        $this->get(route('car.create'))
            ->assertRedirect(route('login'));
    }

    public function test_unverified_user_cannot_open_car_create_page(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('car.create'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_user_without_phone_is_redirected_to_profile(): void
    {
        $user = User::factory()->create([
            'phone' => null,
        ]);

        $this->actingAs($user)
            ->get(route('car.create'))
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('error');
    }

    public function test_verified_user_with_phone_can_open_car_create_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('car.create'))
            ->assertOk();
    }

    public function test_owner_can_open_car_edit_page(): void
    {
        $owner = User::factory()->create();
        $car = Car::factory()->for($owner, 'owner')->create();

        CarFeatures::factory()->for($car)->create();

        $this->actingAs($owner)
            ->get(route('car.edit', $car))
            ->assertOk();
    }

    public function test_other_user_cannot_open_car_edit_page(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $car = Car::factory()->for($owner, 'owner')->create();

        CarFeatures::factory()->for($car)->create();

        $this->actingAs($otherUser)
            ->get(route('car.edit', $car))
            ->assertForbidden();
    }

    public function test_other_user_cannot_update_or_delete_a_car(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $car = Car::factory()->for($owner, 'owner')->create([
            'price' => 10000,
        ]);

        $this->actingAs($otherUser)
            ->put(route('car.update', $car), [
                'price' => 1,
            ])
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('car.destroy', $car))
            ->assertForbidden();

        $this->assertDatabaseHas('cars', [
            'id' => $car->id,
            'price' => 10000,
            'deleted_at' => null,
        ]);
    }
}