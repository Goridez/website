<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CarCard extends Component
{
    /**
     * Create a new component instance.
     */
    public $image;
    public $name;
    public $rate;
    public $fuel;
    public $seat;
    public $detailsID;
    public function __construct($image,$name,$rate,$fuel,$seat,$detailsID)
    {
        $this->image = $image;
        $this->name = $name;
        $this->rate = $rate;
        $this->fuel = $fuel;
        $this->seat = $seat;
        $this->detailsID = $detailsID;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.car-card');
    }
}
