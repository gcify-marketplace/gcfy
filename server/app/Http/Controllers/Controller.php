<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Redirect back, or to the page named in a hidden "_return" field (e.g. /profile?tab=purchases,
     * because the profile tabs do not change the URL). Only same-site paths are accepted.
     */
    protected function backTo(Request $request): RedirectResponse
    {
        $to = (string) $request->input('_return', '');

        $safe = str_starts_with($to, '/') && ! str_starts_with($to, '//') && ! str_contains($to, '\\');

        return $safe ? redirect($to) : back();
    }
}
