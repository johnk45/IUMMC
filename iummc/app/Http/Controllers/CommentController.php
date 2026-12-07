<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    /**
     * List comments for a post.
     * Returns JSON for AJAX loading.
     */
    public function index(Post $post): JsonResponse
    {
        $comments = Comment::query()
            ->where('post_id', $post->id)
            ->whereNull('parent_id')       // top-level only
            ->where('status', 'published')
            ->with([
                'user.profile',
                'user.university',
                'replies' => function ($q) {
                    $q->where('status', 'published')
                      ->with('user.profile', 'user.university')
                      ->oldest();
                },
            ])
            ->oldest()
            ->get();

        return response()->json([
            'comments' => $comments->map(fn ($c) => $this->formatComment($c)),
            'count'    => $post->comments()->where('status', 'published')->count(),
        ]);
    }

    /**
     * Store a new comment or reply.
     */
    public function store(Request $request, Post $post): JsonResponse
    {
        $validated = $request->validate([
            'body'      => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        // If replying, ensure the parent belongs to this post
        if (! empty($validated['parent_id'])) {
            $parent = Comment::find($validated['parent_id']);
            if (! $parent || $parent->post_id !== $post->id) {
                return response()->json(['error' => 'Invalid parent comment.'], 422);
            }
        }

        $comment = DB::transaction(function () use ($validated, $post, $request) {
            $post = Post::query()
                ->whereKey($post->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $comment = Comment::create([
                'post_id'   => $post->id,
                'user_id'   => $request->user()->id,
                'parent_id' => $validated['parent_id'] ?? null,
                'body'      => $validated['body'],
                'status'    => 'published',
            ]);

            $count = $post->comments()
                ->where('status', 'published')
                ->count();
            $post->forceFill(['comments_count' => $count])->save();

            return $comment;
        });

        $comment->load('user.profile', 'user.university');

        // Notify the post author (if not the same person)
        if ($post->user_id !== $request->user()->id) {
            $post->user->notify(new \App\Notifications\PostCommented(
                $request->user(),
                $post,
                $comment
            ));
        }

        // If this is a reply, also notify the parent comment author
        if ($comment->parent_id && $comment->parent) {
            $parentAuthor = $comment->parent->user;

            // Don't notify if it's the same person, or if already notified as post author
            if ($parentAuthor->id !== $request->user()->id
                && $parentAuthor->id !== $post->user_id) {
                $parentAuthor->notify(new \App\Notifications\CommentReplied(
                    $request->user(),
                    $comment->parent,
                    $comment
                ));
            }
        }


        return response()->json([
            'comment' => $this->formatComment($comment),
            'count'   => $post->fresh()->comments_count,
        ], 201);
    }

    /**
     * Delete the user's own comment.
     */
    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $count = DB::transaction(function () use ($comment) {
            $post = $comment->post;
            $commentIds = [$comment->id];
            $parentIds = $commentIds;

            while ($parentIds !== []) {
                $parentIds = Comment::query()
                    ->where('post_id', $post->id)
                    ->whereIn('parent_id', $parentIds)
                    ->pluck('id')
                    ->all();
                $commentIds = array_merge($commentIds, $parentIds);
            }

            Comment::query()->whereKey($commentIds)->delete();

            $count = $post->comments()
                ->where('status', 'published')
                ->count();
            $post->forceFill(['comments_count' => $count])->save();

            return $count;
        });

        return response()->json([
            'deleted' => true,
            'count' => $count,
        ]);
    }

    /**
     * Shape a comment for JSON output.
     */
    protected function formatComment(Comment $comment): array
    {
        return [
            'id'          => $comment->id,
            'body'        => $comment->body,
            'created_at'  => $comment->created_at->diffForHumans(),
            'user_id'     => $comment->user_id,
            'parent_id'   => $comment->parent_id,
            'can_delete'  => auth()->id() === $comment->user_id,
            'user' => [
                'id'         => $comment->user->id,
                'name'       => $comment->user->full_name ?? $comment->user->name,
                'initial'    => strtoupper(substr($comment->user->full_name ?? $comment->user->name, 0, 1)),
                'avatar_url' => $comment->user->profile?->profile_photo
                    ? Storage::disk('public')->url($comment->user->profile->profile_photo)
                    : null,
                'university' => $comment->user->university->short_name
                                    ?? $comment->user->university->name
                                    ?? null,
            ],
            'replies' => $comment->relationLoaded('replies')
                ? $comment->replies->map(fn ($r) => $this->formatComment($r))->toArray()
                : [],
        ];
    }
}