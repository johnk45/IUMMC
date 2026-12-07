<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FollowController extends Controller
{
    /**
     * Return the signed-in user's friends, incoming requests, and suggestions.
     */
    public function hub(Request $request): JsonResponse
    {
        $viewer = $request->user();
        $followingIds = Follow::query()
            ->where('follower_id', $viewer->id)
            ->select('following_id');
        $followerIds = Follow::query()
            ->where('following_id', $viewer->id)
            ->select('follower_id');

        $friends = User::query()
            ->active()
            ->whereIn('id', $followingIds)
            ->whereIn('id', $followerIds)
            ->with(['profile', 'university'])
            ->orderBy('full_name')
            ->take(60)
            ->get();

        $requests = User::query()
            ->active()
            ->join('follows as incoming_follows', 'incoming_follows.follower_id', '=', 'users.id')
            ->where('incoming_follows.following_id', $viewer->id)
            ->whereNotIn('users.id', $followingIds)
            ->select('users.*')
            ->with(['profile', 'university'])
            ->orderByDesc('incoming_follows.created_at')
            ->take(60)
            ->get();

        $suggestions = User::query()
            ->active()
            ->where('id', '!=', $viewer->id)
            ->whereNotIn('id', $followingIds)
            ->whereNotIn('id', $followerIds)
            ->with(['profile', 'university'])
            ->orderByDesc('last_seen_at')
            ->take(60)
            ->get();

        $formatUsers = static fn ($users) => $users->map(static function (User $user) {
            return [
                'id' => $user->id,
                'name' => $user->full_name ?? $user->name,
                'initial' => strtoupper(substr($user->full_name ?? $user->name, 0, 1)),
                'avatar_url' => $user->profile?->profile_photo
                    ? Storage::disk('public')->url($user->profile->profile_photo)
                    : null,
                'university' => $user->university?->short_name ?? $user->university?->name,
                'profile_url' => route('profile.show', $user),
                'is_online' => $user->isOnline(),
            ];
        })->values();

        return response()->json([
            'friends' => $formatUsers($friends),
            'requests' => $formatUsers($requests),
            'suggestions' => $formatUsers($suggestions),
        ]);
    }

    /**
     * Delete an incoming follow request without changing the viewer's follows.
     */
    public function destroyIncomingRequest(Request $request, User $user): JsonResponse
    {
        $viewer = $request->user();

        if ($viewer->is($user)) {
            return response()->json(['error' => 'You cannot remove your own request.'], 422);
        }

        $deleted = DB::transaction(function () use ($viewer, $user) {
            $incoming = Follow::query()
                ->where('follower_id', $user->id)
                ->where('following_id', $viewer->id)
                ->first();

            if (! $incoming) {
                return false;
            }

            $isFriend = Follow::query()
                ->where('follower_id', $viewer->id)
                ->where('following_id', $user->id)
                ->exists();

            $incoming->delete();
            $user->decrement('following_count');
            $viewer->decrement('followers_count');

            if ($isFriend) {
                $viewer->decrement('friends_count');
                $user->decrement('friends_count');
            }

            return true;
        });

        if (! $deleted) {
            return response()->json(['error' => 'This friend request no longer exists.'], 404);
        }

        return response()->json(['deleted' => true]);
    }

    /**
     * Toggle follow/unfollow.
     */
    public function toggle(Request $request, User $user): JsonResponse
    {
        $me = $request->user();

        if ($me->id === $user->id) {
            return response()->json(['error' => 'You cannot follow yourself.'], 422);
        }

        return DB::transaction(function () use ($me, $user) {
            $existing = Follow::query()
                ->where('follower_id', $me->id)
                ->where('following_id', $user->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $me->decrement('following_count');
                $user->decrement('followers_count');

                // If they were friends, remove both friend counts
                $wasMutual = Follow::query()
                    ->where('follower_id', $user->id)
                    ->where('following_id', $me->id)
                    ->exists();
                if ($wasMutual) {
                    $me->decrement('friends_count');
                    $user->decrement('friends_count');
                }

                $following = false;
            } else {
                Follow::create([
                    'follower_id'  => $me->id,
                    'following_id' => $user->id,
                ]);
                $me->increment('following_count');
                $user->increment('followers_count');

                // If they now both follow each other → friends
                $nowMutual = Follow::query()
                    ->where('follower_id', $user->id)
                    ->where('following_id', $me->id)
                    ->exists();
                if ($nowMutual) {
                    $me->increment('friends_count');
                    $user->increment('friends_count');
                }

                $following = true;
                // Notify the followed user
                $user->notify(new \App\Notifications\UserFollowed($me));
            }

            return response()->json([
                'following'       => $following,
                'followers_count' => $user->fresh()->followers_count,
            ]);
        });
    }
}