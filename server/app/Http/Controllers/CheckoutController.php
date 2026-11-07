<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockOrder;

class CheckoutController extends Controller
{
    public function index()
    {
        $order = MockOrder::current();

        return view('checkout.index', [
            'order' => $order,
            'meetup' => MockOrder::meetup(),
            'courierEnabled' => MockOrder::courierEnabled(),
        ]);
    }
}
