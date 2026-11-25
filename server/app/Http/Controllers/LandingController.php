<?php

namespace App\Http\Controllers;

use App\Support\LandingPresenter;

class LandingController extends Controller
{
    public function index()
    {
        $partnerRow = config('landing.partner_row');
        $partnerRow['cards'] = array_map(fn (array $card) => ['image' => asset($card['image'])] + $card, $partnerRow['cards']);

        $vendors = LandingPresenter::vendors();

        return view('landing.index', [
            'partnerRow' => $partnerRow,
            'featureStrip' => config('landing.feature_strip'),
            'categories' => config('landing.categories'),
            'vendors' => $vendors,
            'vendorCategories' => LandingPresenter::vendorCategories($vendors),
            'flashDeals' => LandingPresenter::flashDeals(),
            'stats' => LandingPresenter::stats(),
            'howItWorks' => config('landing.how_it_works'),
            'meetups' => LandingPresenter::meetups(),
        ]);
    }
}
