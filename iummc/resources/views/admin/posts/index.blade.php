@extends('admin.layout')

@section('title', 'Posts')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Posts</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            <div class="sm:col-span-2 relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search post content..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <select name="status"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All statuses</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="hidden" @selected($status === 'hidden')>Hidden</option>
                <option value="reported" @selected($status === 'reported')>Reported</option>
            </select>
        </form>
    </div>

    {{-- Posts list --}}
    <div class="space-y-3">
        @forelse ($posts as $post)
            @php
                $reported = $post->status === 'hidden';
            @endphp
            <div class="bg-white rounded-xl shadow-sm overflow-hidden
                        {{ $post->status === 'hidden' ? 'border-l-4 border-red-500' : '' }}">
                <div class="flex flex-col sm:flex-row">

                    {{-- Content --}}
                    <div class="flex-1 p-4">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-9 h-9 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 text-sm overflow-hidden">
                                @if ($post->user?->profile?->profile_photo)
                                    <img src="{{ Storage::disk('public')->url($post->user->profile->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($post->user?->full_name ?? '?', 0, 1)) }}
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $post->user?->full_name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $post->created_at->diffForHumans() }}
                                    @if ($post->status === 'hidden')
                                        · <span class="text-red-600 font-semibold">Hidden</span>
                                    @endif
                                </p>
                            </div>
                            <span class="text-xs text-gray-500 hidden sm:inline-block">{{ $post->comments_count }} comments</span>
                        </div>

                        @if ($post->body)
                            <p class="text-sm text-gray-900 line-clamp-3 mb-2">{{ Str::limit($post->body, 250) }}</p>
                        @endif

                        {{-- Media preview --}}
                        @if ($post->media->isNotEmpty())
                            <div class="flex gap-1 mb-2">
                                @foreach ($post->media->take(3) as $m)
                                    <div class="w-16 h-16 rounded overflow-hidden bg-gray-100 flex-shrink-0">
                                        <img src="{{ $m->url }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                                @if ($post->media->count() > 3)
                                    <div class="w-16 h-16 rounded bg-gray-100 flex items-center justify-center text-xs text-gray-500 flex-shrink-0">
                                        +{{ $post->media->count() - 3 }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Categories --}}
                        @if ($post->categories->isNotEmpty())
                            <div class="flex gap-1 flex-wrap">
                                @foreach ($post->categories as $cat)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                          style="background-color: {{ $cat->color }}1a; color: {{ $cat->color }};">
                                        {{ $cat->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="sm:w-48 p-4 sm:border-l border-gray-100 flex sm:flex-col gap-2 bg-gray-50 sm:bg-white">
                        <a href="{{ route('admin.posts.show', $post) }}"
                           class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                            <i class="bi bi-eye"></i>
                            View
                        </a>

                        @if ($post->status === 'published')
                            <button type="button"
                                    onclick="openHideModal({{ $post->id }})"
                                    class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1 px-3 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 text-xs font-semibold rounded-lg transition">
                                <i class="bi bi-eye-slash"></i>
                                Hide
                            </button>
                        @elseif ($post->status === 'hidden')
                            <form method="POST" action="{{ route('admin.posts.unhide', $post) }}" class="flex-1 sm:flex-initial">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1 px-3 py-2 bg-green-100 hover:bg-green-200 text-green-700 text-xs font-semibold rounded-lg transition">
                                    <i class="bi bi-eye"></i>
                                    Restore
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                onclick="openDeleteModal({{ $post->id }})"
                                class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1 px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold rounded-lg transition">
                            <i class="bi bi-trash"></i>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <i class="bi bi-file-post text-4xl text-gray-300"></i>
                <p class="mt-3 text-gray-500 text-sm">No posts match your filters.</p>
            </div>
        @endforelse
    </div>

    @if ($posts->hasPages())
        <div class="mt-4">{{ $posts->links() }}</div>
    @endif

    {{-- Hide modal --}}
    <div id="hideModal" class="hidden fixed inset-0 z-[9999]">
        <div class="absolute inset-0 bg-black/60" onclick="closeHideModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Hide post</h2>
                    <button type="button" onclick="closeHideModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form id="hideForm" method="POST" class="p-5">
                    @csrf
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Reason (visible to team)</label>
                    <textarea name="reason"
                              required
                              rows="3"
                              maxlength="500"
                              placeholder="Explain why this post is being hidden…"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-yellow-500"></textarea>
                    <div class="flex items-center justify-end gap-2 mt-4">
                        <button type="button" onclick="closeHideModal()" class="px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-bold rounded-lg transition">
                            Hide post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 z-[9999]">
        <div class="absolute inset-0 bg-black/60" onclick="closeDeleteModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Delete post</h2>
                    <button type="button" onclick="closeDeleteModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form id="deleteForm" method="POST" class="p-5">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-red-700 mb-3">This soft-deletes the post. It won't appear anywhere on the site, but is retained in the database for audit.</p>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Reason</label>
                    <textarea name="reason"
                              required
                              rows="3"
                              maxlength="500"
                              placeholder="Explain why this post is being deleted…"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                    <div class="flex items-center justify-end gap-2 mt-4">
                        <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-sm font-bold rounded-lg transition">
                            Delete post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openHideModal(postId) {
            document.getElementById('hideForm').action = `/admin/posts/${postId}/hide`;
            document.getElementById('hideModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeHideModal() {
            document.getElementById('hideModal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        function openDeleteModal(postId) {
            document.getElementById('deleteForm').action = `/admin/posts/${postId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeHideModal();
                closeDeleteModal();
            }
        });
    </script>

@endsection