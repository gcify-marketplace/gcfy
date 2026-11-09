<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;

// users.status rule: "pending" means the school email is not verified yet.
// When Laravel fires the Verified event (the user clicked the email link),
// a pending account becomes active. Suspended accounts stay suspended.
// Laravel finds this class automatically because it is in app/Listeners.
class ActivateVerifiedUser
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        if ($user->status === 'pending') {
            $user->status = 'active';
            $user->save();
        }
    }
}
