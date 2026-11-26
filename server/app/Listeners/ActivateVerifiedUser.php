<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;

// users.status rule (agreed):
// - students and faculty: "pending" until the school email is verified, then active.
// - vendors: "pending" until an admin approves them, even after verifying their email.
// Laravel fires the Verified event when the user clicks the email link.
// Suspended accounts stay suspended.
// Laravel finds this class automatically because it is in app/Listeners.
class ActivateVerifiedUser
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        // Vendors stay pending: an admin approves them (Admin > User accounts > Approve).
        if ($user->status === 'pending' && $user->user_type !== 'vendor') {
            $user->status = 'active';
            $user->save();
        }
    }
}
