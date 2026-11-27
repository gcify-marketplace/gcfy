<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'user_type' => $request->user_type,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->syncStudentIdFromEmail();

        Auth::login($user);
        $request->session()->regenerate();

        // Registered -> Laravel emails the signed verification link (User implements MustVerifyEmail).
        // If the mail server fails, the account still exists: the verify page says so and offers Resend.
        try {
            event(new Registered($user));
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('verification.notice')->with('status', 'verification-send-failed');
        }

        // Next step: the "check your email" page. The account stays pending until the link is clicked.
        return redirect()->route('verification.notice');
    }
}
