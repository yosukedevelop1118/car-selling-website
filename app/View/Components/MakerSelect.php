<?php

namespace App\View\Components;

use App\Models\Maker;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MakerSelect extends Component
{
    public $makers;
    /**
     * Create a new component instance.
     */
    public function __construct(
        public int|string|null $selectedValue = null,
    ) {
        $this->makers = Maker::query()->orderBy('name')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.maker-select');
    }
}
