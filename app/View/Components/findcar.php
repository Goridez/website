<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class findcar extends Component
{
    /**
     * Create a new component instance.
     */
    public $locationOptions;
    public $location;
    public $starttrip;
    public $endtrip;
    public function __construct($locationOptions,$location,$starttrip,$endtrip)
    {
        $this->locationOptions = $locationOptions;
        $this->location = $location;
        $this->starttrip = $starttrip;
        $this->endtrip = $endtrip;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.findcar');
    }
}
