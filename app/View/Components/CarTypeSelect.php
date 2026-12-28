<?php

namespace App\View\Components;

use App\Support\CarFilterOptions;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CarTypeSelect extends Component
{
    public $car_types;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public int|string|null $selectedValue = null,
    ) {
        $this->car_types = CarFilterOptions::all()['car_types'];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.car-type-select');
    }
}
