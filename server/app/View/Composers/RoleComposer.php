<?php

namespace App\View\Composers;

use App\Models\User;
use App\Support\RoleResolver;
use Illuminate\Contracts\View\View;

class RoleComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();
        $resolved = RoleResolver::effectiveRole($user);

        $view->with([
            'canUseDevOverride' => $user ? User::devOverrideAllowed($user) : false,
            'role' => $resolved['role'],
            'mode' => $resolved['mode'],
        ]);
    }
}
