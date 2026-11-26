<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminReports;
use Illuminate\View\View;

// Platform Administration home: summary cards and the R1–R7 reports.
class DashboardController extends Controller
{
    public function __invoke(AdminReports $reports): View
    {
        return view('admin.dashboard', [
            'summary' => $reports->summary(),
            'reports' => $reports->all(),
        ]);
    }
}
