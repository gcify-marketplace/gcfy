<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingCategoryLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_category_cards_link_to_canonical_product_categories(): void
    {
        $response = $this->get(route('home'))->assertOk();

        foreach (['School Uniform', 'Tech Items', 'School Books', 'School Supplies'] as $category) {
            $response->assertSee(route('products.index', ['category' => $category]), false);
        }
    }

    public function test_products_page_maps_legacy_slugs_and_falls_back_to_all_for_unknown(): void
    {
        $cases = [
            'uniforms' => 'School Uniform',
            'electronics' => 'Tech Items',
            'books' => 'School Books',
            'supplies' => 'School Supplies',
            'School Uniform' => 'School Uniform',
            'Tech Items' => 'Tech Items',
            'School Books' => 'School Books',
            'School Supplies' => 'School Supplies',
            'Digital Services' => 'Digital Services',
            'nonexistent-slug' => 'All',
        ];

        foreach ($cases as $input => $expected) {
            $this->get(route('products.index', ['category' => $input]))
                ->assertOk()
                ->assertViewHas('selectedCategory', $expected);
        }
    }
}
