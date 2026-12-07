<?php

namespace App\Http\Controllers;

use App\Models\AccountLock;
use App\Models\ModerationLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Users list — searchable, filterable, paginated.
     */
    public function index(Request $request): View
    {
        $search = trim($request->query('search', ''));
        $role   = $request->query('role', '');
        $status = $request->query('status', '');

        $query = User::query()
            ->with('university', 'profile')
            ->withCount(['posts', 'followers', 'following']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($role !== '') {
            $query->where('role', $role);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'locked') {
            $query->whereIn('id', function ($q) {
                $q->select('user_id')
                  ->from('account_locks')
                  ->where('is_active', true)
                  ->where('expires_at', '>', now());
            });
        } elseif ($status === 'verified') {
            $query->where('is_verified', true);
        }

        $users = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role', 'status'));
    }

    /**
     * User detail page.
     */
    public function show(User $user): View
    {
        $user->load('university', 'profile');

        $stats = [
            'posts'        => $user->posts()->count(),
            'comments'     => $user->comments()->count(),
            'followers'    => $user->followers()->count(),
            'following'    => $user->following()->count(),
            'friends'      => $user->friends_count,
        ];

        // Active lock (if any)
        $activeLock = AccountLock::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->with('lockedBy')
            ->first();

        // Recent moderation actions against this user
        $recentLogs = ModerationLog::query()
            ->where('target_type', User::class)
            ->where('target_id', $user->id)
            ->with('moderator')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Lock history
        $lockHistory = AccountLock::query()
            ->where('user_id', $user->id)
            ->with('lockedBy', 'liftedBy')
            ->orderByDesc('locked_at')
            ->take(5)
            ->get();

        return view('admin.users.show', compact(
            'user',
            'stats',
            'activeLock',
            'recentLogs',
            'lockHistory'
        ));
    }

    /**
     * Lock a user's account (temporarily).
     */
    public function lock(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
            'days'   => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        // Don't lock a super admin
        if ($user->role === 'super_admin') {
            return back()->withErrors(['error' => 'Cannot lock a super admin account.']);
        }

        // Prevent double-locking
        $existing = AccountLock::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->exists();

        if ($existing) {
            return back()->withErrors(['error' => 'User is already locked.']);
        }

        DB::transaction(function () use ($user, $validated, $request) {
            AccountLock::create([
                'user_id'   => $user->id,
                'locked_by' => $request->user()->id,
                'reason'    => $validated['reason'],
                'locked_at' => now(),
                'expires_at' => now()->addDays((int) $validated['days']),
                'is_active' => true,
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'lock_account',
                'target_type'  => User::class,
                'target_id'    => $user->id,
                'reason'       => $validated['reason'],
                'metadata'     => [
                    'duration_days' => (int) $validated['days'],
                    'user_name'     => $user->full_name ?? $user->name,
                    'user_email'    => $user->email,
                ],
            ]);
        });

        return back()->with('status', "User locked for {$validated['days']} days.");
    }

    /**
     * Unlock (lift the active lock).
     */
    public function unlock(Request $request, User $user): RedirectResponse
    {
        $lock = AccountLock::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        if (! $lock) {
            return back()->withErrors(['error' => 'No active lock found.']);
        }

        DB::transaction(function () use ($lock, $request, $user) {
            $lock->update([
                'is_active' => false,
                'lifted_at' => now(),
                'lifted_by' => $request->user()->id,
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'unlock_account',
                'target_type'  => User::class,
                'target_id'    => $user->id,
                'reason'       => 'Manual unlock by admin',
            ]);
        });

        return back()->with('status', 'User unlocked.');
    }

    /**
     * Toggle verify status.
     */
    public function toggleVerify(Request $request, User $user): RedirectResponse
    {
        $user->update(['is_verified' => ! $user->is_verified]);

        ModerationLog::create([
            'moderator_id' => $request->user()->id,
            'action'       => 'verify_user',
            'target_type'  => User::class,
            'target_id'    => $user->id,
            'reason'       => $user->is_verified ? 'Marked as verified' : 'Removed verification',
        ]);

        return back()->with('status', $user->is_verified ? 'User verified.' : 'Verification removed.');
    }

    /**
     * Toggle active/inactive.
     */
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'super_admin') {
            return back()->withErrors(['error' => 'Cannot deactivate a super admin.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->is_active ? 'User activated.' : 'User deactivated.');
    }
}