<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\User;
use App\Services\ListingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Platform Administration: user account management.
class UserController extends Controller
{
    /**
     * List users with search (name or email) and a status filter.
     */
    public function index(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 50);
        $status = $request->query('status');

        $users = User::query()
            ->with('department')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['pending', 'active', 'suspended', 'closed'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('user_id')
            ->paginate(15)
            ->withQueryString();

        // Same as: SELECT status, COUNT(*) AS total FROM users GROUP BY status;
        $counts = DB::table('users')
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.users.index', [
            'users' => $users,
            'counts' => $counts,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Approve (pending -> active), suspend, or re-activate one account.
     */
    public function updateStatus(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change the status of your own account.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be suspended here.');
        }

        $wasPending = $user->status === 'pending';

        $user->status = $request->validated('status');
        $user->save();

        if ($user->user_type === 'vendor' && $user->status === 'active') {
            ListingService::storeFor($user);
        }

        $verb = match (true) {
            $user->status === 'suspended' => 'suspended',
            $wasPending => 'approved',
            default => 'activated',
        };

        return back()->with('status', "{$user->name} was {$verb}.");
    }
}
