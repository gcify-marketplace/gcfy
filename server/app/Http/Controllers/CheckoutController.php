<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View
    {
        return view('checkout.index', [
            'order' => MockOrder::current(),
            'user' => MockOrder::user(),
            'profileComplete' => MockOrder::profileComplete(),
            'meetupSpots' => MockOrder::meetupSpots(),
            'paymentOptions' => MockOrder::paymentOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO(backend): validate the remaining fields, save the order and its items
        // per seller, then redirect to the order confirmation.
        // TODO(backend): the State B inline profile fields (username, phone, email,
        // campus, delivery_location) must be validated and saved to the user's profile,
        // and totals and quantities must be recomputed on the server - never trust
        // the client-side Alpine totals.
        $validated = $request->validate([
            'payment_mode' => ['required', 'string', Rule::in(array_column(MockOrder::paymentOptions(), 'value'))],
            'meetup_location' => ['required', 'string', 'max:255'],
        ]);

        return redirect()
            ->route('checkout.index')
            ->with('status', 'Order placement is not connected yet.');
    }
}
