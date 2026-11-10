<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /** "Check your email" page. Already verified users go to the success page instead. */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->route('verification.done')
                    : view('auth.verify-email', ['email' => $request->user()->email]);
    }

    /** Shown right after the email link is clicked. */
    public function done(Request $request): RedirectResponse|View
    {
        if (! $request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return view('auth.email-verified', ['user' => $request->user()]);
    }
}
