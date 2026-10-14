<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

// Public page layout, used as <x-main-layout>. Works for guests too.
class MainLayout extends Component
{
    public function render(): View
    {
        return view('layouts.main');
    }
}
