<?php

namespace App\View\Components;

use App\Support\CarFilterOptions;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ModelSelect extends Component
{
    public $models;

    public function __construct(
        public int|string|null $selectedValue = null,
    ) {
        $this->models = CarFilterOptions::all()['models'];
    }

    public function render(): View|Closure|string
    {
        // dd($this->models->count());
        return view('components.model-select');
    }
}