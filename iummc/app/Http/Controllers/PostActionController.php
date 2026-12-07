<?php

namespace App\Http\Controllers;

use App\Models\HiddenPost;
use App\Models\Post;
use App\Models\Report;
use App\Models\SavedPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostActionController extends Controller
{
    /**
     * Toggle save/unsave.
     */
    public function toggleSave(Request $request, Post $post): JsonResponse
    {
        $user = $request->user();

        $existing = SavedPost::where('user_id', $user->id)
            ->where('post_id', $post->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['saved' => false]);
        }

        SavedPost::create(['user_id' => $user->id, 'post_id' => $post->id]);
        return response()->json(['saved' => true]);
    }

    /**
     * Toggle hide/unhide from feed.
     */
    public function toggleHide(Request $request, Post $post): JsonResponse
    {
        $user = $request->user();

        $existing = HiddenPost::where('user_id', $user->id)
            ->where('post_id', $post->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['hidden' => false]);
        }

        HiddenPost::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
            'reason'  => $request->input('reason'),
        ]);

        return response()->json(['hidden' => true]);
    }

    /**
     * Report a post.
     */
    public function report(Request $request, Post $post): JsonResponse
    {
        $user = $request->user();

        if ($post->user_id === $user->id) {
            return response()->json(['error' => 'You cannot report your own post.'], 422);
        }

        $validated = $request->validate([
            'reason' => ['required', 'in:harassment,spam,inappropriate,hate,fraud,malicious_link,medical_misinformation,threats,impersonation,other'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        // Prevent duplicates
        $existing = Report::where('reporter_id', $user->id)
            ->where('reportable_type', Post::class)
            ->where('reportable_id', $post->id)
            ->first();

        if ($existing) {
            return response()->json(['error' => 'You already reported this post.'], 422);
        }

        Report::create([
            'reporter_id'     => $user->id,
            'reportable_type' => Post::class,
            'reportable_id'   => $post->id,
            'reason'          => $validated['reason'],
            'details'         => $validated['details'] ?? null,
            'status'          => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Report submitted. Thank you.']);
    }

    /**
     * Soft-delete a post (owner only).
     */
    public function destroy(Request $request, Post $post): JsonResponse
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['error' => 'You can only delete your own posts.'], 403);
        }

        DB::transaction(function () use ($post) {
            $post->user()->decrement('posts_count');
            $post->delete();
        });

        return response()->json(['success' => true]);
    }

    /**
     * Save status for AJAX (does current user have this saved?).
     */
    public function saveStatus(Request $request, Post $post): JsonResponse
    {
        $saved = SavedPost::where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->exists();

        return response()->json(['saved' => $saved]);
    }
}