<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\ProductPresenter;

// /catalog: the simple listing page from the frontend starter, now on the products table.
class CatalogController extends Controller
{
    public function index()
    {
        $products = ProductPresenter::query()
            ->whereNotIn('status', ['archived', 'draft'])
            ->orderByDesc('posted_at')
            ->get();

        $listings = collect(ProductPresenter::products($products))->map(fn (array $p) => [
            'id' => $p['id'],
            'title' => $p['name'],
            'price' => $p['price'],
            'condition' => $p['condition'] ?? 'Service',
            'seller' => $p['seller'],
            'category' => $p['category'],
        ])->all();

        return view('catalog.index', [
            'listings' => $listings,
            'categories' => Category::orderBy('category_id')->pluck('name')->prepend('All')->all(),
        ]);
    }
}
