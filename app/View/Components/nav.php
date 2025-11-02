<?php

namespace App\View\Components;

use Closure;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class nav extends Component
{

    public $items ;
    public $active;

    public function __construct()
    {
        $this->items = config('nav');
        $this->active = Route::currentRouteName();
    }


    public function render(): View|Closure|string
    {
        return view('components.nav');
    }
}
