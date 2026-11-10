<?php

namespace App\View\Composers;

use App\Support\RoleResolver;
use Illuminate\Contracts\View\View;

class RoleComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();
        $resolved = RoleResolver::effectiveRole($user);

        $view->with([
            'canUseDevOverride' => $user ? \App\Models\User::devOverrideAllowed($user) : false,
            'role' => $resolved['role'],
            'mode' => $resolved['mode'],
        ]);
    }
}
