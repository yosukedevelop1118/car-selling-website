<?php

namespace Tests\Feature;

use App\Models\Maker;
use App\Support\CarFilterOptions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use stdClass;
use Tests\TestCase;

class CarFilterOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_options_are_cached_as_plain_arrays(): void
    {
        $maker = Maker::factory()->create([
            'name' => 'Toyota',
        ]);

        $options = CarFilterOptions::all();

        $this->assertInstanceOf(stdClass::class, $options['makers']->first());
        $this->assertSame('Toyota', $options['makers']->first()->name);

        $cached = Cache::get('car-filter-options');

        $this->assertIsArray($cached);
        $this->assertSame([
            'id' => $maker->id,
            'name' => 'Toyota',
        ], $cached['makers'][0]);

        array_walk_recursive($cached, function ($value) {
            $this->assertFalse(is_object($value));
        });
    }

    public function test_cached_filter_options_can_be_forgotten(): void
    {
        $maker = Maker::factory()->create([
            'name' => 'Toyota',
        ]);

        $this->assertSame(
            'Toyota',
            CarFilterOptions::all()['makers']->first()->name
        );

        $maker->update([
            'name' => 'Lexus',
        ]);

        $this->assertSame(
            'Toyota',
            CarFilterOptions::all()['makers']->first()->name
        );

        CarFilterOptions::forget();

        $this->assertSame(
            'Lexus',
            CarFilterOptions::all()['makers']->first()->name
        );
    }
}