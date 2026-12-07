<?php

namespace App\Http\Controllers;

use App\Models\ModerationLog;
use App\Models\Post;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminPostController extends Controller
{
    /**
     * List all posts with filters.
     */
    public function index(Request $request): View
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $query = Post::query()
            ->with(['user.profile', 'user.university', 'categories', 'media'])
            ->withCount('comments');

        if ($search !== '') {
            $query->where('body', 'LIKE', "%{$search}%");
        }

        if ($status === 'published') {
            $query->where('status', 'published');
        } elseif ($status === 'hidden') {
            $query->where('status', 'hidden');
        } elseif ($status === 'reported') {
            $query->whereIn('id', function ($q) {
                $q->select('reportable_id')
                  ->from('reports')
                  ->where('reportable_type', Post::class)
                  ->where('status', 'pending');
            });
        }

        $posts = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'status'));
    }

    /**
     * Post detail with reports.
     */
    public function show(Post $post): View
    {
        $post->load(['user.profile', 'user.university', 'categories', 'media']);

        $reports = Report::query()
            ->where('reportable_type', Post::class)
            ->where('reportable_id', $post->id)
            ->with('reporter.profile')
            ->orderByDesc('created_at')
            ->get();

        $logs = ModerationLog::query()
            ->where('target_type', Post::class)
            ->where('target_id', $post->id)
            ->with('moderator')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.posts.show', compact('post', 'reports', 'logs'));
    }

    /**
     * Hide a post (soft moderation).
     */
    public function hide(Request $request, Post $post): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if ($post->status === 'hidden') {
            return back()->withErrors(['error' => 'Post is already hidden.']);
        }

        DB::transaction(function () use ($post, $request) {
            $post->update([
                'status'        => 'hidden',
                'hidden_reason' => $request->input('reason'),
                'hidden_by'     => $request->user()->id,
                'hidden_at'     => now(),
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'hide_post',
                'target_type'  => Post::class,
                'target_id'    => $post->id,
                'reason'       => $request->input('reason'),
                'metadata'     => [
                    'body'     => substr($post->body ?? '', 0, 200),
                    'author_id' => $post->user_id,
                ],
            ]);
        });

        return back()->with('status', 'Post hidden.');
    }

    /**
     * Unhide a post.
     */
    public function unhide(Request $request, Post $post): RedirectResponse
    {
        if ($post->status !== 'hidden') {
            return back()->withErrors(['error' => 'Post is not hidden.']);
        }

        DB::transaction(function () use ($post, $request) {
            $post->update([
                'status'        => 'published',
                'hidden_reason' => null,
                'hidden_by'     => null,
                'hidden_at'     => null,
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'unhide_post',
                'target_type'  => Post::class,
                'target_id'    => $post->id,
                'reason'       => 'Restored by admin',
            ]);
        });

        return back()->with('status', 'Post restored.');
    }

    /**
     * Soft-delete a post.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($post, $request) {
            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'delete_post',
                'target_type'  => Post::class,
                'target_id'    => $post->id,
                'reason'       => $request->input('reason'),
                'metadata'     => [
                    'body'      => $post->body,
                    'author_id' => $post->user_id,
                ],
            ]);

            // Decrement the user's post count
            $post->user()->decrement('posts_count');

            $post->delete();
        });

        return redirect()->route('admin.posts')->with('status', 'Post deleted.');
    }
}