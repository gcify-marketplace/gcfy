<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockLanding;

class LandingController extends Controller
{
    public function index()
    {
        $partnerRow = MockLanding::partnerRow();
        $featureStrip = MockLanding::featureStrip();

        return view('landing.index', [
            'partnerRow' => $partnerRow,
            'featureStrip' => $featureStrip,
            'categories' => MockLanding::categories(),
            'vendors' => MockLanding::vendors(),
            'vendorCategories' => MockLanding::vendorCategories(),
            'flashDeals' => MockLanding::flashDeals(),
            'stats' => MockLanding::stats(),
            'howItWorks' => MockLanding::howItWorks(),
        ]);
    }
}
