<?php

namespace App\View\Components;

use App\Support\CarFilterOptions;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MakerSelect extends Component
{
    public $makers;

    public function __construct(
        public int|string|null $selectedValue = null,
    ) {
        $this->makers = CarFilterOptions::all()['makers'];
    }

    public function render(): View|Closure|string
    {
        return view('components.maker-select');
    }
}