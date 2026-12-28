<?php

namespace App\Support;

use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model as CarModel;
use App\Models\State;
use Illuminate\Support\Facades\Cache;

class CarFilterOptions
{
    private const CACHE_KEY = 'car-filter-options';

    public static function all(): array
    {
        $cached = Cache::memo()->remember(
            self::CACHE_KEY,
            now()->addHour(),
            fn (): array => [
                'makers' => Maker::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (Maker $maker): array => [
                        'id' => $maker->id,
                        'name' => $maker->name,
                    ])
                    ->all(),

                'models' => CarModel::query()
                    ->orderBy('name')
                    ->get(['id', 'name', 'maker_id'])
                    ->map(fn (CarModel $model): array => [
                        'id' => $model->id,
                        'name' => $model->name,
                        'maker_id' => $model->maker_id,
                    ])
                    ->all(),

                'states' => State::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (State $state): array => [
                        'id' => $state->id,
                        'name' => $state->name,
                    ])
                    ->all(),

                'cities' => City::query()
                    ->orderBy('name')
                    ->get(['id', 'name', 'state_id'])
                    ->map(fn (City $city): array => [
                        'id' => $city->id,
                        'name' => $city->name,
                        'state_id' => $city->state_id,
                    ])
                    ->all(),

                'car_types' => CarType::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (CarType $carType): array => [
                        'id' => $carType->id,
                        'name' => $carType->name,
                    ])
                    ->all(),

                'fuel_types' => FuelType::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (FuelType $fuelType): array => [
                        'id' => $fuelType->id,
                        'name' => $fuelType->name,
                    ])
                    ->all(),
            ]
        );

        return collect($cached)
            ->map(fn (array $items) => collect($items)
                ->map(fn (array $item): object => (object) $item))
            ->all();
    }

    public static function forget(): void
    {
        Cache::memo()->forget(self::CACHE_KEY);
    }
}