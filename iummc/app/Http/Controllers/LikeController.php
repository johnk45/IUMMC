<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LikeController extends Controller
{
    /**
     * Toggle a like on a post (or other likeable model).
     *
     * If the user has already liked this item, remove the like.
     * Otherwise, create a new like.
     */
    public function toggle(Request $request, Post $post): JsonResponse
    {
        $user = $request->user();

        return DB::transaction(function () use ($user, $post) {
            $post = Post::query()
                ->whereKey($post->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $existing = Like::query()
                ->where('user_id', $user->id)
                ->where('likeable_type', Post::class)
                ->where('likeable_id', $post->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $liked = false;
            } else {
                Like::create([
                    'user_id'       => $user->id,
                    'likeable_type' => Post::class,
                    'likeable_id'   => $post->id,
                    'reaction_type' => 'like',
                ]);
                $liked = true;

                if ($post->user_id !== $user->id) {
                    $post->user->notify(new \App\Notifications\PostLiked($user, $post));
                }
            }

            $post->forceFill([
                'likes_count' => $post->likes()->count(),
            ])->save();

            return response()->json([
                'liked' => $liked,
                'count' => $post->likes_count,
            ]);
        });
    }
}