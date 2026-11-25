<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportHelpbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_help_center_renders_the_helpbot_for_guests(): void
    {
        $this->get(route('support.help-center'))
            ->assertOk()
            ->assertSee('GC Campus Helpbot')
            ->assertSee('Open GC Campus Helpbot');
    }

    public function test_customer_support_renders_the_launcher_and_chat_button(): void
    {
        $this->get(route('support.customer-support'))
            ->assertOk()
            ->assertSee('GC Campus Helpbot')
            ->assertSee('Open GC Campus Helpbot')
            ->assertSee('Chat with Helpbot')
            ->assertSee('open-helpbot', false);
    }

    public function test_contact_page_does_not_render_the_helpbot(): void
    {
        $this->get(route('support.contact'))
            ->assertOk()
            ->assertDontSee('GC Campus Helpbot')
            ->assertDontSee('Open GC Campus Helpbot')
            ->assertDontSee('Chat with Helpbot');
    }

    public function test_authenticated_users_see_the_same_helpbot(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('support.help-center'))
            ->assertOk()
            ->assertSee('GC Campus Helpbot')
            ->assertSee('Open GC Campus Helpbot');
    }

    public function test_helpbot_markup_stays_relative_and_does_not_hook_the_messenger_dock(): void
    {
        $html = view('components.support.helpbot')->render();

        $this->assertStringNotContainsString('open-chat', $html);
        $this->assertStringNotContainsString('http://', $html);
        $this->assertStringNotContainsString('https://', $html);
        $this->assertStringNotContainsString('fetch(', $html);
        $this->assertStringNotContainsString('api-key', strtolower($html));
        $this->assertStringContainsString('href="/support/contact"', $html);
    }

    public function test_helpbot_quick_replies_come_from_the_config_faqs(): void
    {
        $this->get(route('support.help-center'))
            ->assertOk()
            ->assertSee('How do I verify my student account?')
            ->assertSee('Is GCfy free to use?')
            ->assertSee('Who can use the marketplace?');
    }
}
