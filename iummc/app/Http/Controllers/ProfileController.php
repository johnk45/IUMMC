<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Post;
use App\Models\PostMedia;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $user->load(['university', 'profile']);

        $posts = Post::query()
            ->where('user_id', $user->id)
            ->published()
            ->recent()
            ->with(['user.profile', 'user.university', 'categories', 'media'])
            ->withCount('likes')
            ->take(10)
            ->get();

        $photoCount = PostMedia::query()
            ->whereHas('post', fn ($q) => $q->where('user_id', $user->id)->published())
            ->where('type', 'image')
            ->count();

        $isOwnProfile = $request->user()->id === $user->id;

        $isFollowing = false;
        if (! $isOwnProfile) {
            $isFollowing = $request->user()
                ->following()
                ->where('following_id', $user->id)
                ->exists();
        }

        return view('profile.show', compact(
            'user', 'posts', 'photoCount', 'isOwnProfile', 'isFollowing'
        ));
    }

    public function photos(User $user): JsonResponse
    {
        $paths = PostMedia::query()
            ->whereHas('post', fn ($q) => $q->where('user_id', $user->id)->published())
            ->where('type', 'image')
            ->orderByDesc('created_at')
            ->take(60)
            ->pluck('path');

        $urls = $paths->map(fn ($p) => Storage::disk('public')->url($p));

        return response()->json(['photos' => $urls]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $userFields = ['name', 'full_name', 'email', 'phone'];
        $profileFields = [
            'bio', 'course', 'year_of_study', 'location', 'gender',
            'ministry_focus', 'availability', 'languages', 'interests',
            'certifications', 'missionary_experience',
        ];

        $user->fill(array_intersect_key($data, array_flip($userFields)));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        $profile = $user->profile ?? $user->profile()->create([]);
        $profile->update(array_intersect_key($data, array_flip($profileFields)));

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $user = $request->user();
        $profile = $user->profile ?? $user->profile()->create([]);

        if ($profile->profile_photo) {
            Storage::disk('public')->delete($profile->profile_photo);
        }

        $path = $request->file('avatar')->store('avatars/' . date('Y/m'), 'public');
        $profile->update(['profile_photo' => $path]);

        return response()->json([
            'success' => true,
            'url'     => Storage::disk('public')->url($path),
        ]);
    }

    public function updateCover(Request $request): JsonResponse
    {
        $request->validate([
            'cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $user = $request->user();
        $profile = $user->profile ?? $user->profile()->create([]);

        if ($profile->cover_photo) {
            Storage::disk('public')->delete($profile->cover_photo);
        }

        $path = $request->file('cover')->store('covers/' . date('Y/m'), 'public');
        $profile->update(['cover_photo' => $path]);

        return response()->json([
            'success' => true,
            'url'     => Storage::disk('public')->url($path),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    /**
     * AJAX: return this user's friends (mutual follows).
     */
    public function friends(Request $request, User $user): JsonResponse
    {
        $friends = $user->following()
            ->whereIn('users.id', function ($query) use ($user) {
                $query->select('following_id')
                      ->from('follows')
                      ->where('follower_id', $user->id);
            })
            ->whereIn('users.id', function ($query) use ($user) {
                $query->select('follower_id')
                      ->from('follows')
                      ->where('following_id', $user->id);
            })
            ->with('profile', 'university')
            ->take(60)
            ->get();

        // Is the viewer (logged-in user) a friend of this user?
        $viewer = $request->user();
        $viewerIsFriend = false;

        if ($viewer->id !== $user->id) {
            $viewerIsFriend = $viewer->following()
                ->where('following_id', $user->id)
                ->exists()
                && $user->following()
                ->where('following_id', $viewer->id)
                ->exists();
        }

        $friendIds = $friends->pluck('id')->toArray();

        $formatted = $friends->map(function ($f) use ($viewer, $friendIds) {
            return [
                'id'         => $f->id,
                'name'       => $f->full_name ?? $f->name,
                'initial'    => strtoupper(substr($f->full_name ?? $f->name, 0, 1)),
                'avatar_url' => $f->profile?->profile_photo
                    ? \Storage::disk('public')->url($f->profile->profile_photo)
                    : null,
                'university' => $f->university?->short_name ?? $f->university?->name ?? null,
                'profile_url' => route('profile.show', $f),
            ];
        });

        return response()->json([
            'friends'          => $formatted,
            'count'            => $friends->count(),
            'viewer_is_friend' => $viewerIsFriend,
        ]);
    }

    /**
     * Check whether the given user is a friend of the viewer.
     * Used for displaying "Friends" badges.
     */
    public function friendStatus(Request $request, User $user): JsonResponse
    {
        $viewer = $request->user();

        if ($viewer->id === $user->id) {
            return response()->json(['is_friend' => false, 'is_self' => true]);
        }

        $isFriend = $viewer->following()
            ->where('following_id', $user->id)
            ->exists()
            && $user->following()
            ->where('following_id', $viewer->id)
            ->exists();

        return response()->json(['is_friend' => $isFriend, 'is_self' => false]);
    }

}