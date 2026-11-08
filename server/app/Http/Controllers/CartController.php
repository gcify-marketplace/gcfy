<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockCart;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index', [
            'cartItems' => MockCart::items(),
            'freeShippingThreshold' => MockCart::freeShippingThreshold(),
        ]);
    }
}
