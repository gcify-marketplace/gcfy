<?php

namespace Tests\Feature;

use App\Models\StoreReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// "Report Seller" -> store_reports, and the admin queue at /admin/reports.
class StoreReportTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_buyer_reports_a_store_once_while_it_is_open(): void
    {
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->postJson('/stores/2/reports', ['reason' => 'No-show on meet up', 'details' => 'Waited 30 minutes.'])
            ->assertCreated();
        $this->assertDatabaseHas('store_reports', ['reporter_id' => $buyer->user_id, 'store_id' => 2, 'reason' => 'No-show on meet up', 'status' => 'open']);

        $this->actingAs($buyer)->postJson('/stores/2/reports', ['reason' => 'Other'])
            ->assertUnprocessable()->assertJsonValidationErrors('reason');
    }

    public function test_reason_must_be_from_the_list_and_guests_cannot_report(): void
    {
        $this->postJson('/stores/2/reports', ['reason' => 'Other'])->assertUnauthorized();

        $this->actingAs(User::factory()->create())->postJson('/stores/2/reports', ['reason' => 'I just dislike them'])
            ->assertUnprocessable();
    }

    public function test_owner_cannot_report_own_store(): void
    {
        $this->actingAs($this->storeOwner(2))->postJson('/stores/2/reports', ['reason' => 'Other'])->assertUnprocessable();
    }

    public function test_admin_resolves_a_report_and_reporter_is_notified(): void
    {
        $buyer = User::factory()->create();
        $this->actingAs($buyer)->postJson('/stores/2/reports', ['reason' => 'Harassment'])->assertCreated();
        $report = StoreReport::firstOrFail();

        $this->actingAs($buyer)->get('/admin/reports')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => 1]);
        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertSee('Harassment')->assertSee($buyer->email);
        $this->actingAs($admin)->patch("/admin/reports/{$report->report_id}", ['status' => 'resolved'])->assertRedirect();

        $this->assertSame('resolved', $report->fresh()->status);
        $this->assertSame($admin->user_id, $report->fresh()->resolved_by);
        $this->assertDatabaseHas('notifications', ['user_id' => $buyer->user_id, 'title' => 'Report resolved']);
    }
}
