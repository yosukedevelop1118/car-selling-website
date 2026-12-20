<?php

namespace App\View\Components;

use App\Models\FuelType;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FuelTypeSelect extends Component
{
    public $fuel_types;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public int|string|null $selectedValue = null,
    ) {
        $this->fuel_types = FuelType::query()->orderBy('name')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.fuel-type-select');
    }
}
