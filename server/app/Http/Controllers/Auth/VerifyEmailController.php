<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

// The link in the email: /verify-email/{id}/{hash}?expires=...&signature=...
// EmailVerificationRequest checks the signature, the expiry (60 min) and that the link belongs to the logged-in user.
class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail() && $request->user()->markEmailAsVerified()) {
            // Verified -> ActivateVerifiedUser sets students/faculty to active (vendors stay pending for admin approval).
            event(new Verified($request->user()));
        }

        return redirect()->route('verification.done');
    }
}
