@extends('admin.layout')

@section('title', 'Post #' . $post->id)

@section('content')

    <a href="{{ route('admin.posts') }}" class="inline-flex items-center gap-1 text-sm text-purple-700 hover:underline mb-4">
        <i class="bi bi-arrow-left"></i> Back to posts
    </a>

    @if (session('status'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-4 text-sm">
            <i class="bi bi-check-circle-fill"></i> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4 text-sm">
            @foreach ($errors->all() as $e)
                <div>• {{ $e }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- MAIN — the post --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Post card --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                @if ($post->status === 'hidden')
                    <div class="bg-red-50 border-b border-red-200 px-4 py-2 text-sm text-red-800">
                        <i class="bi bi-eye-slash-fill"></i>
                        This post is hidden. Reason: {{ $post->hidden_reason ?? 'No reason recorded' }}
                    </div>
                @endif

                <div class="p-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold overflow-hidden">
                            @if ($post->user?->profile?->profile_photo)
                                <img src="{{ Storage::disk('public')->url($post->user->profile->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($post->user?->full_name ?? '?', 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <a href="{{ $post->user ? route('profile.show', $post->user) : '#' }}" target="_blank"
                               class="font-semibold text-gray-900 hover:underline">
                                {{ $post->user?->full_name ?? 'Unknown' }}
                            </a>
                            <p class="text-xs text-gray-500">{{ $post->created_at->format('M j, Y · g:i A') }}</p>
                        </div>
                    </div>
                </div>

                @if ($post->body)
                    <div class="px-4 py-3">
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $post->body }}</p>
                    </div>
                @endif

                @if ($post->media->isNotEmpty())
                    <div class="grid grid-cols-2 gap-1 p-4">
                        @foreach ($post->media as $m)
                            <img src="{{ $m->url }}" class="w-full aspect-square object-cover rounded-lg cursor-zoom-in"
                                 onclick="window.open('{{ $m->url }}', '_blank')">
                        @endforeach
                    </div>
                @endif

                <div class="px-4 py-2 border-t border-gray-100 text-xs text-gray-500 flex items-center gap-4">
                    <span><i class="bi bi-heart-fill text-red-400"></i> {{ $post->likes_count }} likes</span>
                    <span><i class="bi bi-chat-fill text-blue-400"></i> {{ $post->comments_count }} comments</span>
                    <span><i class="bi bi-share-fill text-green-400"></i> {{ $post->shares_count }} shares</span>
                </div>
            </div>

            {{-- Reports --}}
            @if ($reports->isNotEmpty())
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-flag-fill text-red-600"></i>
                        Reports ({{ $reports->count() }})
                    </h2>

                    <div class="space-y-2">
                        @foreach ($reports as $report)
                            <div class="p-3 bg-red-50/50 rounded-lg border border-red-100">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ $report->reporter?->full_name ?? 'Unknown' }}</p>
                                    <span class="text-xs text-gray-500">{{ $report->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-700">
                                    <strong>Reason:</strong> <span class="capitalize">{{ str_replace('_', ' ', $report->reason) }}</span>
                                </p>
                                @if ($report->details)
                                    <p class="text-sm text-gray-700 mt-1">{{ $report->details }}</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-1">Status: <span class="capitalize">{{ $report->status }}</span></p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- SIDEBAR — actions --}}
        <div class="space-y-4">

            {{-- Actions card --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="font-bold text-gray-900 mb-3">Actions</h2>

                @if ($post->status === 'published')
                    <form method="POST" action="{{ route('admin.posts.hide', $post) }}" class="mb-2">
                        @csrf
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Reason (for hiding)</label>
                        <textarea name="reason" required rows="2" maxlength="500"
                                  placeholder="Why is this post being hidden?"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-2 resize-none"></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-bold rounded-lg transition">
                            <i class="bi bi-eye-slash"></i> Hide post
                        </button>
                    </form>
                @elseif ($post->status === 'hidden')
                    <form method="POST" action="{{ route('admin.posts.unhide', $post) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-lg transition">
                            <i class="bi bi-eye"></i> Restore post
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                      onsubmit="return confirm('Delete this post? This is a soft-delete but removed from public view.')">
                    @csrf
                    @method('DELETE')
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Reason (for deletion)</label>
                    <textarea name="reason" required rows="2" maxlength="500"
                              placeholder="Why is this post being deleted?"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-2 resize-none"></textarea>
                    <button type="submit" class="w-full px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-sm font-bold rounded-lg transition">
                        <i class="bi bi-trash"></i> Delete post
                    </button>
                </form>
            </div>

            {{-- Author --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="font-bold text-gray-900 mb-3">Author</h2>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold overflow-hidden">
                        @if ($post->user?->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url($post->user->profile->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($post->user?->full_name ?? '?', 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $post->user?->full_name ?? 'Unknown' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $post->user?->email }}</p>
                    </div>
                </div>
                @if ($post->user)
                    <a href="{{ route('admin.users.show', $post->user) }}"
                       class="block w-full text-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition">
                        View user →
                    </a>
                @endif
            </div>

            {{-- Moderation log --}}
            @if ($logs->isNotEmpty())
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3">History</h2>
                    <div class="space-y-2">
                        @foreach ($logs as $log)
                            <div class="text-xs">
                                <p class="text-gray-900 font-semibold capitalize">{{ str_replace('_', ' ', $log->action) }}</p>
                                <p class="text-gray-500">By {{ $log->moderator?->full_name ?? 'Unknown' }} · {{ $log->created_at->diffForHumans() }}</p>
                                @if ($log->reason)
                                    <p class="text-gray-600 mt-0.5 italic">"{{ $log->reason }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection