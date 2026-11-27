<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use App\Services\AdminReports;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Admin dashboard: summary cards and the R1–R7 SQL reports, on the full demo data.
class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // DatabaseSeeder: lookups, users, 6 stores, 12 products, 6 sample orders
    }

    private function admin(): User
    {
        return User::where('email', 'admin@gordoncollege.edu.ph')->firstOrFail();
    }

    public function test_only_admins_can_open_the_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $student = User::where('email', 'ana.reyes@gordoncollege.edu.ph')->firstOrFail();
        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_admin_sees_the_summary_and_all_seven_reports(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Admin Dashboard');

        foreach (AdminReports::SQL as [$title]) {
            $response->assertSee($title);
        }
        $response->assertDontSee('Show SQL')
            ->assertDontSee('View SQL')
            ->assertDontSee('Hide SQL')
            ->assertDontSee('GROUP BY');
    }

    public function test_r3_counts_orders_per_status(): void
    {
        $rows = collect((new AdminReports)->run('r3'))->pluck('total', 'status');

        // OrderSeeder: 3 completed, 1 pending_meetup, 1 to_pay, 1 cancelled
        $this->assertEquals(3, $rows['completed']);
        $this->assertEquals(1, $rows['pending_meetup']);
        $this->assertEquals(1, $rows['to_pay']);
        $this->assertEquals(1, $rows['cancelled']);
    }

    public function test_r2_left_join_keeps_stores_without_reviews(): void
    {
        $rows = collect((new AdminReports)->run('r2'));

        $this->assertCount(Store::count(), $rows);
        $this->assertTrue($rows->contains(fn ($r) => $r->reviews == 0 && $r->avg_rating === null));
    }

    public function test_r1_only_counts_completed_orders_with_at_least_500(): void
    {
        foreach ((new AdminReports)->run('r1') as $row) {
            $this->assertGreaterThanOrEqual(500, (float) $row->total_sales);
        }
    }

    public function test_r7_lists_users_without_a_store(): void
    {
        $emails = collect((new AdminReports)->run('r7'))->pluck('email');

        $this->assertContains('ana.reyes@gordoncollege.edu.ph', $emails);
        $this->assertNotContains(Store::first()->owner->email, $emails);
    }

    public function test_r8_ranks_stores_by_completed_sales_with_revenue_share_percentage(): void
    {
        $rows = collect((new AdminReports)->run('r8'));

        $this->assertNotEmpty($rows);
        $this->assertEquals(1, (int) $rows->first()->sales_rank);

        // Verify descending sales order and dense_rank consistency.
        $previousSales = PHP_FLOAT_MAX;
        foreach ($rows as $row) {
            $this->assertLessThanOrEqual($previousSales, (float) $row->total_sales);
            $previousSales = (float) $row->total_sales;
        }

        // Revenue shares across all ranked stores should sum to ~100%.
        $totalShare = $rows->sum(fn ($r) => (float) $r->revenue_share_pct);
        $this->assertEqualsWithDelta(100.0, $totalShare, 0.5);
    }

    public function test_r9_returns_top_three_products_per_category_by_units_sold(): void
    {
        $rows = collect((new AdminReports)->run('r9'));

        $this->assertNotEmpty($rows);

        foreach ($rows->groupBy('category') as $category => $items) {
            $this->assertLessThanOrEqual(3, $items->count(), "Category {$category} exceeded top 3");
            $this->assertSame(
                range(1, $items->count()),
                $items->pluck('category_rank')->map(fn ($r) => (int) $r)->values()->all()
            );

            $prevUnits = PHP_INT_MAX;
            foreach ($items as $item) {
                $this->assertLessThanOrEqual($prevUnits, (int) $item->units_sold);
                $prevUnits = (int) $item->units_sold;
            }
        }
    }
}
