<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Services\SupportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function helpCenter()
    {
        return view('support.help-center');
    }

    public function customerSupport()
    {
        return view('support.customer-support');
    }

    public function contact(Request $request): View
    {
        // Logged-in members see their own tickets and the admin's status under the form.
        $tickets = $request->user()
            ? SupportTicket::where('user_id', $request->user()->user_id)->orderByDesc('ticket_id')->limit(10)->get()
            : collect();

        return view('support.contact', ['myTickets' => $tickets]);
    }

    /** Contact form -> support_tickets (SupportService). Guests can send too. */
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:1900'],
            'role' => ['nullable', 'string', Rule::in(config('support.contact_roles'))],
        ]);

        $ticket = SupportService::open($request->user(), $data);

        return redirect()->back()->with('success', "Your message has been sent (ticket #{$ticket->ticket_id}). We will reply to {$ticket->email}.");
    }

    /** Help center article page (content in config/support.php). */
    public function article(string $slug): View
    {
        $article = Arr::first(config('support.articles'), fn ($a) => $a['slug'] === $slug);
        abort_if($article === null, 404);

        return view('support.article', [
            'article' => $article,
            'others' => array_values(array_filter(config('support.articles'), fn ($a) => $a['slug'] !== $slug)),
        ]);
    }
}
