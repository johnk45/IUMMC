<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[800px] mx-auto px-3 sm:px-4 mt-6">

            {{-- Search bar --}}
            <form method="GET" action="{{ route('search') }}" class="mb-5">
                <div class="relative">
                    <input type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Search people, posts, universities..."
                           class="w-full bg-white border border-gray-200 rounded-full pl-12 pr-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                           autofocus>
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                </div>
            </form>

            @if (strlen($q) < 2)
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <i class="bi bi-search text-5xl text-gray-300"></i>
                    <p class="mt-3 text-lg font-semibold text-gray-600">Start searching</p>
                    <p class="text-sm text-gray-500 mt-1">Type at least 2 characters to find people, posts, or universities.</p>
                </div>
            @else

                {{-- Tabs --}}
                <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                    <div class="flex border-b border-gray-100">
                        <a href="{{ route('search', ['q' => $q, 'type' => 'all']) }}"
                           class="flex-1 text-center py-3 text-sm font-semibold transition
                                  {{ $type === 'all' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                            All
                        </a>
                        <a href="{{ route('search', ['q' => $q, 'type' => 'people']) }}"
                           class="flex-1 text-center py-3 text-sm font-semibold transition
                                  {{ $type === 'people' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                            People
                        </a>
                        <a href="{{ route('search', ['q' => $q, 'type' => 'posts']) }}"
                           class="flex-1 text-center py-3 text-sm font-semibold transition
                                  {{ $type === 'posts' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                            Posts
                        </a>
                        <a href="{{ route('search', ['q' => $q, 'type' => 'universities']) }}"
                           class="flex-1 text-center py-3 text-sm font-semibold transition
                                  {{ $type === 'universities' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                            Universities
                        </a>
                    </div>
                </div>

                {{-- ============ PEOPLE ============ --}}
                @if (($type === 'all' || $type === 'people') && ($people->isNotEmpty() || $type === 'people'))
                    <section class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide">People</h2>
                            @if ($type === 'all' && $counts['people'] > 5)
                                <a href="{{ route('search.people', ['q' => $q]) }}"
                                   class="text-xs text-purple-700 hover:underline font-semibold">
                                    See all {{ $counts['people'] }} →
                                </a>
                            @endif
                        </div>

                        @if ($people->isEmpty())
                            <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">
                                No people found for "{{ $q }}"
                            </div>
                        @else
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                                @foreach ($people as $person)
                                    <a href="{{ route('profile.show', $person) }}"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition border-b border-gray-100 last:border-b-0">
                                        <div class="w-11 h-11 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                                            @if ($person->profile?->profile_photo)
                                                <img src="{{ Storage::disk('public')->url($person->profile->profile_photo) }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($person->full_name ?? $person->name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-gray-900 truncate">{{ $person->full_name ?? $person->name }}</p>
                                            <p class="text-xs text-gray-500 truncate">
                                                {{ $person->university?->name ?? 'No university' }}
                                                @if ($person->is_verified)
                                                    · <i class="bi bi-patch-check-fill text-blue-600 text-xs"></i> Verified
                                                @endif
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif

                {{-- ============ POSTS ============ --}}
                @if (($type === 'all' || $type === 'posts') && ($posts->isNotEmpty() || $type === 'posts'))
                    <section class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Posts</h2>
                            @if ($type === 'all' && $counts['posts'] > 5)
                                <a href="{{ route('search.posts', ['q' => $q]) }}"
                                   class="text-xs text-purple-700 hover:underline font-semibold">
                                    See all {{ $counts['posts'] }} →
                                </a>
                            @endif
                        </div>

                        @if ($posts->isEmpty())
                            <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">
                                No posts found for "{{ $q }}"
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach ($posts as $post)
                                    <x-feed.post-card :post="$post" />
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif

                {{-- ============ UNIVERSITIES ============ --}}
                @if (($type === 'all' || $type === 'universities') && ($universities->isNotEmpty() || $type === 'universities'))
                    <section class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Universities</h2>
                            @if ($type === 'all' && $counts['universities'] > 5)
                                <a href="{{ route('search.universities', ['q' => $q]) }}"
                                   class="text-xs text-purple-700 hover:underline font-semibold">
                                    See all {{ $counts['universities'] }} →
                                </a>
                            @endif
                        </div>

                        @if ($universities->isEmpty())
                            <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">
                                No universities found for "{{ $q }}"
                            </div>
                        @else
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                                @foreach ($universities as $uni)
                                    <div class="flex items-center gap-3 px-4 py-3 border-b border-gray-100 last:border-b-0">
                                        <div class="w-11 h-11 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                                            <i class="bi bi-mortarboard-fill text-lg"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-gray-900 truncate">{{ $uni->name }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $uni->city ?? $uni->country }}
                                                @if ($uni->users_count)
                                                    · {{ $uni->users_count }} {{ $uni->users_count === 1 ? 'member' : 'members' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif

            @endif

        </div>
    </div>
</x-app-layout>