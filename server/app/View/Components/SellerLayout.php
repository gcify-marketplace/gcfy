<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

// Seller Hub layout, used as <x-seller-layout>. Seller mode + verified email gated in the view.
class SellerLayout extends Component
{
    public function render(): View
    {
        return view('layouts.seller');
    }
}
