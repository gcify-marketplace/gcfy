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

    public function test_greeting_chips_live_in_the_thread_and_a_suggested_strip_replaces_them(): void
    {
        $html = view('components.support.helpbot')->render();

        $this->assertStringContainsString('data-helpbot-thread', $html);
        $this->assertStringContainsString('x-show="showInitialChips"', $html);
        $this->assertStringContainsString('x-show="showStrip"', $html);
        $this->assertStringContainsString('x-for="question in stripSuggestions"', $html);
        $this->assertStringContainsString('edge-fade scrollbar-hide', $html);
        $this->assertStringNotContainsString('Suggested questions', $html);
        $this->assertStringContainsString('>Suggested</p>', $html);
        $this->assertStringContainsString('x-text="message.time"', $html);
        $this->assertStringContainsString('sm:h-[min(560px,calc(100dvh_-_7rem))]', $html);
    }

    public function test_alpine_state_tracks_initial_chips_and_unused_suggestions(): void
    {
        $js = file_get_contents(base_path('resources/js/alpine/helpbot.js'));

        $this->assertStringContainsString('get showInitialChips()', $js);
        $this->assertStringContainsString('get stripSuggestions()', $js);
        $this->assertStringContainsString('get showStrip()', $js);
        $this->assertStringContainsString('markSuggestionUsed(question)', $js);
        $this->assertStringContainsString('usedSuggestions: []', $js);
    }

    public function test_composer_and_header_have_the_requested_states(): void
    {
        $html = view('components.support.helpbot')->render();

        $this->assertStringNotContainsString('bg-brand-light', $html);
        $this->assertStringContainsString('aria-label="Start over"', $html);
        $this->assertStringContainsString('@click="resetConversation()"', $html);
        $this->assertStringContainsString(':aria-disabled="canSend ? \'false\' : \'true\'"', $html);
        $this->assertStringContainsString(':disabled="!canSend"', $html);
        $this->assertStringContainsString('maxlength="300"', $html);
        $this->assertStringContainsString('enterkeyhint="send"', $html);
        $this->assertStringContainsString('text-base leading-6', $html);
        $this->assertStringContainsString('x-show="remaining <= 50"', $html);
        $this->assertStringContainsString('Ask about accounts, orders, or meetups', $html);
    }

    public function test_alpine_handles_send_state_growth_and_reset(): void
    {
        $js = file_get_contents(base_path('resources/js/alpine/helpbot.js'));

        $this->assertStringContainsString('get canSend()', $js);
        $this->assertStringContainsString('get remaining()', $js);
        $this->assertStringContainsString('resizeComposer()', $js);
        $this->assertStringContainsString('resetConversation()', $js);
        $this->assertStringContainsString('this.request.abort()', $js, 'Start over cancels the pending reply');
    }

    public function test_panel_wires_viewport_scroll_lock_and_jump_button(): void
    {
        $html = view('components.support.helpbot')->render();

        $this->assertStringContainsString('aria-label="GC Campus Helpbot"', $html);
        $this->assertStringContainsString(':style="panelStyle"', $html);
        $this->assertStringContainsString('@scroll="onThreadScroll()"', $html);
        $this->assertStringContainsString('x-show="unread"', $html);
        $this->assertStringContainsString('@click="jumpToLatest()"', $html);
        $this->assertStringContainsString('@open-helpbot.window="openPanel($event)"', $html);
        $this->assertStringContainsString('safe-top', $html);
        $this->assertStringContainsString('safe-bottom', $html);
    }

    public function test_alpine_manages_viewport_scroll_and_focus(): void
    {
        $js = file_get_contents(base_path('resources/js/alpine/helpbot.js'));

        $this->assertStringContainsString('get panelStyle()', $js);
        $this->assertStringContainsString('bindViewport()', $js);
        $this->assertStringContainsString('unbindViewport()', $js);
        $this->assertStringContainsString('window.visualViewport', $js);
        $this->assertStringContainsString('lockBodyScroll()', $js);
        $this->assertStringContainsString('unlockBodyScroll()', $js);
        $this->assertStringContainsString('isTouchDevice()', $js);
        $this->assertStringContainsString('isNearBottom()', $js);
        $this->assertStringContainsString('jumpToLatest()', $js);
        $this->assertStringContainsString('this.opener', $js);
    }

    public function test_alpine_asks_the_server_instead_of_matching_in_the_browser(): void
    {
        $js = file_get_contents(base_path('resources/js/alpine/helpbot.js'));

        $this->assertStringContainsString('fetch(this.payload.endpoint', $js);
        $this->assertStringContainsString('X-CSRF-TOKEN', $js);
        $this->assertStringContainsString('conversation_id', $js);
        $this->assertStringContainsString('response.status === 429', $js);
        $this->assertStringNotContainsString('relatedMatch(', $js);
    }
}
