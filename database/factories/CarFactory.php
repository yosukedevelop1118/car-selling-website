<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'maker_id' => Maker::inRandomOrder()->first()->id,
            // 'model_id' => function(array $attributes) {
            //     return Model::where('maker_id', $attributes['maker_id'])
            //     ->inRandomOrder()->first()->id;
            // },
            // 'year' => fake()->year(),
            // 'price' => ((int)fake()->randomFloat(2, 5, 100))* 1000,
            // 'vin' => strtoupper(Str::random(length:17)),
            // 'mileage' => ((int)fake()->randomFloat(2, 5, 500))* 1000,
            // 'car_type_id' => CarType::inRandomOrder()->first()->id,
            // 'fuel_type_id' => FuelType::inRandomOrder()->first()->id,
            // 'user_id' => User::inRandomOrder()->first()->id,
            // 'city_id' => City::inRandomOrder()->first()->id,
            // 'address' => fake()->address(),
            // 'phone' => function(array $attributes) {
            //     return User::find($attributes['user_id'])->phone;
            // },
            // 'description' => fake()->text(2000),
            // 'published_at' => fake()->optional(0.9)
            // ->dateTimeBetween('-1 month', '+1 day')


                'maker_id' => Maker::factory(),
                'model_id' => function (array $attributes) {
                    return Model::factory()
                        ->create(['maker_id' => $attributes['maker_id']])
                        ->id;
                },
                'year' => fake()->numberBetween(1990, 2026),
                'price' => fake()->numberBetween(5, 100) * 1000,
                'vin' => strtoupper(Str::random(17)),
                'mileage' => fake()->numberBetween(5, 500) * 1000,
                'car_type_id' => CarType::factory(),
                'fuel_type_id' => FuelType::factory(),
                'user_id' => User::factory(),
                'city_id' => City::factory(),
                'address' => fake()->address(),
                'phone' => fake()->unique()->numerify('090########'),
                'description' => fake()->text(2000),
                'published_at' => now()->subDay(),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => now()->subDay(),
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}