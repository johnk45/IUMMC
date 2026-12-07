<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Main search page with tabs (all / people / posts / universities).
     */
    public function index(Request $request): View
    {
        $q = trim($request->query('q', ''));
        $type = $request->query('type', 'all');

        $people = collect();
        $posts = collect();
        $universities = collect();

        if (strlen($q) >= 2) {
            if ($type === 'all' || $type === 'people') {
                $people = $this->searchPeople($q);
            }

            if ($type === 'all' || $type === 'posts') {
                $posts = $this->searchPosts($q);
            }

            if ($type === 'all' || $type === 'universities') {
                $universities = $this->searchUniversities($q);
            }
        }

        // Counts for "see all" links
        $counts = [
            'people'       => strlen($q) >= 2 ? $this->countPeople($q) : 0,
            'posts'        => strlen($q) >= 2 ? $this->countPosts($q) : 0,
            'universities' => strlen($q) >= 2 ? $this->countUniversities($q) : 0,
        ];

        return view('search.index', [
            'q'             => $q,
            'type'          => $type,
            'people'        => $people,
            'posts'         => $posts,
            'universities'  => $universities,
            'counts'        => $counts,
        ]);
    }

    /**
     * Full people results (paginated).
     */
    public function people(Request $request): View
    {
        $q = trim($request->query('q', ''));

        $results = strlen($q) >= 2
            ? $this->peopleQuery($q)->paginate(20)
            : User::query()->whereRaw('1=0')->paginate(20);

        return view('search.people', [
            'q'       => $q,
            'results' => $results,
        ]);
    }

    /**
     * Full posts results (paginated).
     */
    public function posts(Request $request): View
    {
        $q = trim($request->query('q', ''));

        $results = strlen($q) >= 2
            ? $this->postsQuery($q)->paginate(15)
            : Post::query()->whereRaw('1=0')->paginate(15);

        return view('search.posts', [
            'q'       => $q,
            'results' => $results,
        ]);
    }

    /**
     * Full universities results (paginated).
     */
    public function universities(Request $request): View
    {
        $q = trim($request->query('q', ''));

        $results = strlen($q) >= 2
            ? $this->universitiesQuery($q)->paginate(20)
            : University::query()->whereRaw('1=0')->paginate(20);

        return view('search.universities', [
            'q'       => $q,
            'results' => $results,
        ]);
    }

    /**
     * AJAX autocomplete endpoint for the nav search bar.
     * Returns top 3 of each category.
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $q = trim($request->query('q', ''));

        if (strlen($q) < 2) {
            return response()->json([
                'people' => [],
                'posts'  => [],
            ]);
        }

        $people = $this->searchPeople($q, 3)->map(fn ($u) => [
            'id'         => $u->id,
            'name'       => $u->full_name ?? $u->name,
            'initial'    => strtoupper(substr($u->full_name ?? $u->name, 0, 1)),
            'avatar_url' => $u->profile?->profile_photo
                ? \Storage::disk('public')->url($u->profile->profile_photo)
                : null,
            'university' => $u->university?->short_name ?? $u->university?->name ?? null,
            'url'        => route('profile.show', $u),
        ]);

        $posts = $this->searchPosts($q, 3)->map(fn ($p) => [
            'id'         => $p->id,
            'body'       => \Illuminate\Support\Str::limit($p->body, 80),
            'author'     => $p->user?->full_name ?? $p->user?->name ?? 'Unknown',
            'author_url' => $p->user ? route('profile.show', $p->user) : '#',
        ]);

        return response()->json([
            'people' => $people,
            'posts'  => $posts,
            'q'      => $q,
        ]);
    }

    // =========================================================================
    // QUERY BUILDERS
    // =========================================================================

    protected function peopleQuery(string $q)
    {
        return User::query()
            ->active()
            ->where(function ($query) use ($q) {
                $query->where('full_name', 'LIKE', "%{$q}%")
                      ->orWhere('name', 'LIKE', "%{$q}%")
                      ->orWhere('email', 'LIKE', "%{$q}%");
            })
            ->with('profile', 'university')
            ->orderBy('full_name');
    }

    protected function postsQuery(string $q)
    {
        return Post::query()
            ->published()
            ->where(function ($query) use ($q) {
                $query->where('body', 'LIKE', "%{$q}%");
            })
            ->with(['user.profile', 'user.university', 'categories', 'media'])
            ->recent();
    }

    protected function universitiesQuery(string $q)
    {
        return University::query()
            ->active()
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('short_name', 'LIKE', "%{$q}%")
                      ->orWhere('city', 'LIKE', "%{$q}%");
            })
            ->withCount('users')
            ->orderBy('name');
    }

    // =========================================================================
    // SEARCH LIMITERS
    // =========================================================================

    protected function searchPeople(string $q, int $limit = 5)
    {
        return $this->peopleQuery($q)->take($limit)->get();
    }

    protected function searchPosts(string $q, int $limit = 5)
    {
        return $this->postsQuery($q)->take($limit)->get();
    }

    protected function searchUniversities(string $q, int $limit = 5)
    {
        return $this->universitiesQuery($q)->take($limit)->get();
    }

    protected function countPeople(string $q): int
    {
        return $this->peopleQuery($q)->count();
    }

    protected function countPosts(string $q): int
    {
        return $this->postsQuery($q)->count();
    }

    protected function countUniversities(string $q): int
    {
        return $this->universitiesQuery($q)->count();
    }
}