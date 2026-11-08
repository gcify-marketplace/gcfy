<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockCatalog;

class CatalogController extends Controller
{
    public function index()
    {
        return view('catalog.index', [
            'listings' => MockCatalog::listings(),
            'categories' => MockCatalog::categories(),
        ]);
    }
}
