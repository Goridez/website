<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class trendingoffers extends Component
{
    /**
     * Create a new component instance.
     */
    public $coupondata;
    public function __construct($coupondata)
    {
        $this->coupondata = $coupondata;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.trendingoffers');
    }
}
