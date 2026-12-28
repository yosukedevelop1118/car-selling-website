<?php

namespace App\View\Components;

use App\Support\CarFilterOptions;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StateSelect extends Component
{
    public $states;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public int|string|null $selectedValue = null,
    )
    {
        $this->states = CarFilterOptions::all()['states'];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.state-select');
    }
}
