<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostMedia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FeedController extends Controller
{
    /**
     * Show the home feed.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $posts = Post::query()
            ->published()
            ->recent()
            ->with([
                'user.profile',
                'user.university',
                'categories',
                'media',
            ])
            ->take(20)
            ->get();


        $hiddenPostIds = \App\Models\HiddenPost::where('user_id', $user->id)->pluck('post_id');

        $posts = Post::query()
            ->published()
            ->recent()
            ->whereNotIn('id', $hiddenPostIds)
            ->with([
                'user.profile',
                'user.university',
                'categories',
                'media',
            ])
            ->take(20)
            ->get();


        $categories = PostCategory::active()->get();

        $onlineUsers = User::query()
            ->online()
            ->where('id', '!=', $user->id)
            ->with('profile')
            ->orderByDesc('last_seen_at')
            ->take(10)
            ->get();

        // Suggested users — active, has university, not already followed, not self
        $friendSuggestions = User::query()
            ->active()
            ->where('id', '!=', $user->id)
            ->whereNotNull('university_id')
            ->whereNotIn('id', function ($q) use ($user) {
                $q->select('following_id')
                  ->from('follows')
                  ->where('follower_id', $user->id);
            })
            ->with('profile', 'university')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('feed.index', compact(
            'posts',
            'categories',
            'onlineUsers',
            'friendSuggestions'
        ));
    }

    /**
     * Store a new post — text, images, or both.
     * Returns JSON for AJAX requests; redirect for form POSTs.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'body'          => ['nullable', 'string', 'max:5000'],
            'category_slug' => ['nullable', 'string', 'exists:post_categories,slug'],
            'images'        => ['nullable', 'array', 'max:4'],
            'images.*'      => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif',
                'max:5120',
                'dimensions:max_width=8000,max_height=8000',
            ],
        ], [
            'images.max'          => 'You can upload at most 4 images per post.',
            'images.*.max'        => 'Each image must be smaller than 5 MB.',
            'images.*.image'      => 'One of the uploaded files is not a valid image.',
            'images.*.mimes'      => 'Images must be JPG, PNG, WEBP, or GIF.',
            'images.*.dimensions' => 'Image dimensions must not exceed 8000×8000px.',
        ]);

        $hasText   = ! empty(trim((string) ($validated['body'] ?? '')));
        $hasImages = $request->hasFile('images');

        if (! $hasText && ! $hasImages) {
            $msg = 'Please write something or add at least one photo.';

            if ($request->wantsJson()) {
                return response()->json(['errors' => ['body' => [$msg]]], 422);
            }

            return back()->withErrors(['body' => $msg])->withInput();
        }

        try {
            $post = DB::transaction(function () use ($request, $validated, $hasText, $hasImages) {
                $type = match (true) {
                    $hasImages && $hasText => 'mixed',
                    $hasImages             => 'media',
                    default                => 'text',
                };

                $post = Post::create([
                    'user_id'    => $request->user()->id,
                    'body'       => $validated['body'] ?? null,
                    'type'       => $type,
                    'visibility' => 'public',
                    'status'     => 'published',
                ]);

                if (! empty($validated['category_slug'])) {
                    $category = PostCategory::where('slug', $validated['category_slug'])->first();
                    if ($category) {
                        $post->categories()->attach($category->id);
                    }
                }

                if ($hasImages) {
                    $folder = 'posts/' . now()->format('Y/m');

                    foreach ($request->file('images') as $index => $file) {
                        $extension = strtolower($file->getClientOriginalExtension());
                        $filename  = sprintf('%s_%s.%s', $post->id, bin2hex(random_bytes(6)), $extension);
                        $path      = $file->storeAs($folder, $filename, 'public');

                        if (! $path) {
                            throw new \RuntimeException('Failed to store image.');
                        }

                        PostMedia::create([
                            'post_id'    => $post->id,
                            'type'       => 'image',
                            'path'       => $path,
                            'sort_order' => $index,
                            'alt_text'   => null,
                        ]);
                    }
                }

                $request->user()->increment('posts_count');

                return $post;
            });
        } catch (\Throwable $e) {
            report($e);
            $msg = 'Something went wrong while publishing your post. Please try again.';

            if ($request->wantsJson()) {
                return response()->json(['errors' => ['body' => [$msg]]], 500);
            }

            return back()->withErrors(['body' => $msg])->withInput();
        }

        if ($request->wantsJson()) {
            $post->load(['user.profile', 'user.university', 'categories', 'media']);

            $html = view('components.feed.post-card', ['post' => $post])->render();

            return response()->json([
                'success' => true,
                'html'    => $html,
                'post_id' => $post->id,
            ], 201);
        }

        return redirect()->route('dashboard')->with('status', 'Post published successfully!');
    }
}