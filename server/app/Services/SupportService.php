<?php

namespace App\Services;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Customer Support: the contact form writes support_tickets (guests too: user_id NULL);
 * admins answer them at /admin/support (the answer is e-mailed, and a bell for members).
 * Status flow: open -> answered -> closed (or open -> closed).
 */
class SupportService
{
    public const STATUSES = ['open', 'answered', 'closed'];

    public static function open(?User $user, array $data): SupportTicket
    {
        // Logged-out suspended users submitting an appeal via /support/contact are linked to their account
        // so admins in /admin/support can immediately identify and review/unsuspend them.
        if ($user === null && ! empty($data['email'])) {
            $user = User::where('email', strtolower(trim((string) $data['email'])))
                ->where('status', 'suspended')
                ->first();
        }

        // support_tickets.sender_role: student | faculty | vendor | guest (from the account, not the form)
        $role = $user ? (in_array($user->user_type, ['student', 'faculty', 'vendor'], true) ? $user->user_type : 'student') : 'guest';
        $asked = filled($data['role'] ?? null) ? '[Writing as: '.$data['role'].'] ' : '';

        $ticket = SupportTicket::create([
            'user_id' => $user?->user_id,
            'name' => mb_substr($data['name'], 0, 160),
            'email' => mb_substr($data['email'], 0, 190),
            'sender_role' => $role,
            'subject' => mb_substr($data['subject'], 0, 150),
            'message' => mb_substr($asked.$data['message'], 0, 2000),
            'status' => 'open',
        ]);

        // Let every admin know there is a new ticket.
        User::where('is_admin', 1)->pluck('user_id')->each(fn ($id) => NotificationService::notify(
            $id, 'system', 'New support ticket #'.$ticket->ticket_id, $ticket->subject.' from '.$ticket->name, '/admin/support'
        ));

        return $ticket;
    }

    /** Admin answers: persist reply on ticket, e-mail to sender, bell for member, status = answered. */
    public static function answer(SupportTicket $ticket, string $reply, User $admin): void
    {
        $ticket->admin_reply = $reply;
        $ticket->replied_at = now();
        $ticket->status = 'answered';
        $ticket->save();

        $body = "Hi {$ticket->name},\n\n{$reply}\n\n— GC Marketplace Support ({$admin->name})\n\nYour message (ticket #{$ticket->ticket_id}, \"{$ticket->subject}\"):\n{$ticket->message}";

        try {
            Mail::raw($body, fn ($m) => $m->to($ticket->email, $ticket->name)->subject("Re: {$ticket->subject} [Ticket #{$ticket->ticket_id}]"));
        } catch (\Throwable $e) {
            // The answer is still recorded; mail problems are logged (MAIL_MAILER=log in local setups).
            Log::warning('Support answer e-mail failed', ['ticket' => $ticket->ticket_id, 'error' => $e->getMessage()]);
        }

        if ($ticket->user_id) {
            NotificationService::notify(
                $ticket->user_id,
                'system',
                'Support answered ticket #'.$ticket->ticket_id,
                mb_substr($reply, 0, 200),
                '/support/contact?ticket='.$ticket->ticket_id
            );
        }
    }

    public static function close(SupportTicket $ticket): void
    {
        $ticket->status = 'closed';
        $ticket->save();
    }
}
