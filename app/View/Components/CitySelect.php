<?php

namespace App\View\Components;

use App\Support\CarFilterOptions;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CitySelect extends Component
{
    public $cities;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public int|string|null $selectedValue = null,
    )
    {
        $this->cities = CarFilterOptions::all()['cities'];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.city-select');
    }
}
