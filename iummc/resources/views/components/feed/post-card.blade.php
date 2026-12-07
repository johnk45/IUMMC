@props(['post'])

@php
    $currentUserLiked = $post->likes()
        ->where('user_id', auth()->id())
        ->exists();

    $images = $post->media->where('type', 'image')->take(4);
    $imageCount = $images->count();
@endphp

<article id="post-{{ $post->id }}" class="bg-white rounded-2xl shadow-sm mb-5 overflow-hidden" data-post-id="{{ $post->id }}">
   

    {{-- Header --}}
    <div class="flex items-start gap-3 p-4 pb-2">
        <a href="{{ route('profile.show', $post->user) }}"
           class="w-11 h-11 rounded-full bg-[#6d28d9] text-white flex items-center justify-center font-bold flex-shrink-0 text-base hover:opacity-90 transition overflow-hidden">
            @if ($post->user->profile?->profile_photo)
                <img src="{{ Storage::disk('public')->url($post->user->profile->profile_photo) }}"
                     alt="{{ $post->user->full_name ?? $post->user->name }}"
                     class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($post->user->full_name ?? $post->user->name ?? '?', 0, 1)) }}
            @endif
        </a>

        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-1 flex-wrap">
                <a href="{{ route('profile.show', $post->user) }}"
                   class="font-bold text-[15px] text-gray-900 hover:underline truncate">
                    {{ $post->user->full_name ?? $post->user->name ?? 'Unknown' }}
                </a>
                @if ($post->user->is_verified ?? false)
                    <i class="bi bi-patch-check-fill text-blue-600 text-sm"></i>
                @endif

                @foreach ($post->categories->take(1) as $category)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold"
                          style="background-color: {{ $category->color }}22; color: {{ $category->color }};">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 mt-0.5">
                @if ($post->user->university)
                    {{ $post->user->university->short_name ?? $post->user->university->name }} ·
                @endif
                {{ $post->created_at->diffForHumans() }}
                @if ($post->is_edited)
                    · edited
                @endif
            </p>
        </div>

       
{{--three dots button--}}
        <div class="relative" x-data="{ open: false }">
            <button type="button"
                    class="post-menu-btn text-gray-400 hover:text-gray-700 text-lg p-1 rounded-full hover:bg-gray-100 transition"
                    onclick="togglePostMenu(this)"
                    aria-label="Post options">
                <i class="bi bi-three-dots"></i>
            </button>

            <div class="post-menu-dropdown hidden absolute right-0 top-full mt-1 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 z-30 py-1"
                 data-post-id="{{ $post->id }}"
                 data-is-mine="{{ auth()->id() === $post->user_id ? 'true' : 'false' }}">

                @if (auth()->id() === $post->user_id)
                    {{-- OWN POST MENU --}}
                    <a href="#" onclick="event.preventDefault(); showInfoToast('Edit coming soon');"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                        <i class="bi bi-pencil-square w-4"></i>
                        Edit post
                    </a>

                    <button type="button"
                            onclick="deletePost({{ $post->id }})"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition text-left">
                        <i class="bi bi-trash w-4"></i>
                        Delete post
                    </button>
                @else
                    {{-- OTHERS' POST MENU --}}
                    <button type="button"
                            onclick="toggleSavePost({{ $post->id }}, this)"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition text-left">
                        <i class="bi bi-bookmark post-save-icon w-4"></i>
                        <span class="post-save-label">Save post</span>
                    </button>

                    <button type="button"
                            onclick="toggleHidePost({{ $post->id }}, this)"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition text-left">
                        <i class="bi bi-eye-slash w-4"></i>
                        Hide post
                    </button>

                    <div class="border-t border-gray-100 my-1"></div>

                    <button type="button"
                            onclick="copyPostLink({{ $post->id }})"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition text-left">
                        <i class="bi bi-link-45deg w-4"></i>
                        Copy link
                    </button>

                    <div class="border-t border-gray-100 my-1"></div>

                    <button type="button"
                            onclick="openReportModal({{ $post->id }})"
                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-yellow-700 hover:bg-yellow-50 transition text-left">
                        <i class="bi bi-flag w-4"></i>
                        Report post
                    </button>
                @endif
            </div>
        </div>


    </div>


    {{-- ==================== BODY ==================== --}}
    @if ($post->body)
        <div class="post-text px-4 pb-3">
            <p id="post-body-{{ $post->id }}" class="post-body-text text-[15px] text-gray-800 whitespace-pre-line leading-relaxed">{{ $post->body }}</p>
            <button type="button"
                    class="post-see-more"
                    aria-controls="post-body-{{ $post->id }}"
                    aria-expanded="false"
                    hidden>See more</button>
        </div>
    @endif

    {{-- ==================== MEDIA ==================== --}}
    @if ($imageCount > 0)
        @if ($imageCount === 1)
            {{-- Single image, full width --}}
            <div class="post-single-media px-0 sm:px-4 pb-2">
                <img src="{{ $images->first()->url }}"
                     alt="{{ $images->first()->alt_text ?? 'Post image' }}"
                     loading="lazy"
                     class="post-single-image w-full max-w-full h-auto object-contain sm:rounded-lg cursor-zoom-in"
                     onclick="openImageViewer('{{ $images->first()->url }}')">
            </div>
        @elseif ($imageCount === 2)
            <div class="px-0 sm:px-4 pb-2 grid grid-cols-2 gap-1">
                @foreach ($images as $img)
                    <img src="{{ $img->url }}"
                         alt=""
                         loading="lazy"
                         class="w-full aspect-square object-cover sm:rounded-lg cursor-zoom-in"
                         onclick="openImageViewer('{{ $img->url }}')">
                @endforeach
            </div>
        @elseif ($imageCount === 3)
            <div class="px-0 sm:px-4 pb-2 grid grid-cols-3 grid-rows-2 gap-1 h-[clamp(180px,65vw,360px)]">
                <img src="{{ $images[0]->url }}" alt="" loading="lazy"
                     class="w-full h-full object-cover sm:rounded-tl-lg cursor-zoom-in col-span-2 row-span-2"
                     onclick="openImageViewer('{{ $images[0]->url }}')">
                <img src="{{ $images[1]->url }}" alt="" loading="lazy"
                     class="w-full h-full object-cover cursor-zoom-in"
                     onclick="openImageViewer('{{ $images[1]->url }}')">
                <img src="{{ $images[2]->url }}" alt="" loading="lazy"
                     class="w-full h-full object-cover sm:rounded-br-lg cursor-zoom-in"
                     onclick="openImageViewer('{{ $images[2]->url }}')">
            </div>
        @elseif ($imageCount === 4)
            <div class="px-0 sm:px-4 pb-2 grid grid-cols-2 gap-1">
                @foreach ($images as $i => $img)
                    <img src="{{ $img->url }}" alt="" loading="lazy"
                         class="w-full aspect-square object-cover cursor-zoom-in
                                {{ $i === 0 ? 'sm:rounded-tl-lg' : '' }}
                                {{ $i === 1 ? 'sm:rounded-tr-lg' : '' }}
                                {{ $i === 2 ? 'sm:rounded-bl-lg' : '' }}
                                {{ $i === 3 ? 'sm:rounded-br-lg' : '' }}"
                         onclick="openImageViewer('{{ $img->url }}')">
                @endforeach
            </div>
        @endif
    @endif

    {{-- ==================== STATS BAR ==================== --}}
    <div class="px-4 py-2 flex items-center justify-between text-sm text-gray-500">
        <div class="flex items-center gap-1">
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-100 text-red-500 text-xs">❤️</span>
            <span class="like-count">{{ $post->likes_count }}</span>
        </div>
        <div class="flex items-center gap-3 text-xs">
            <span><span class="comment-count">{{ $post->comments_count }}</span> comments</span>
            @if ($post->shares_count > 0)
                <span>{{ $post->shares_count }} shares</span>
            @endif
        </div>
    </div>

    {{-- ==================== ACTIONS ==================== --}}
    <div class="post-action-bar">
        <button type="button"
                class="post-action-button like-btn {{ $currentUserLiked ? 'liked' : '' }}"
                data-post-id="{{ $post->id }}"
                data-liked="{{ $currentUserLiked ? 'true' : 'false' }}"
                aria-pressed="{{ $currentUserLiked ? 'true' : 'false' }}"
                aria-label="Like post">
            <i class="bi bi-hand-thumbs-up{{ $currentUserLiked ? '-fill' : '' }}" aria-hidden="true"></i>
            <span>Like</span>
        </button>

        <button type="button"
                class="post-action-button comment-toggle-btn"
                data-post-id="{{ $post->id }}"
                aria-label="Comment on post">
            <i class="bi bi-chat" aria-hidden="true"></i>
            <span>Comment</span>
        </button>

        <button type="button" class="post-action-button" aria-label="Share post">
            <i class="bi bi-share" aria-hidden="true"></i>
            <span>Share</span>
        </button>

        <button type="button"
                class="post-action-button save-post-button"
                aria-label="Save post"
                title="Save post">
            <i class="bi bi-bookmark" aria-hidden="true"></i>
            <span>Save</span>
        </button>
    </div>

    {{-- ==================== COMMENTS ==================== --}}
    <div class="comments-section border-t border-gray-100 hidden" data-post-id="{{ $post->id }}">
        <div class="px-4 pt-3">
            <div class="comments-list space-y-3"></div>

            <div class="comment-composer flex items-start gap-2 mt-3 pb-3">
                <div class="w-8 h-8 rounded-full bg-[#062c4f] text-[#f6c343] flex items-center justify-center text-xs font-bold flex-shrink-0 overflow-hidden">
                    @if (auth()->user()->profile?->profile_photo)
                        <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                             alt="{{ auth()->user()->full_name ?? auth()->user()->name }}"
                             class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <form class="comment-form flex-1 min-w-0" data-post-id="{{ $post->id }}">
                    @csrf
                    <div class="flex items-center bg-gray-100 rounded-full pl-4 pr-1 py-1 focus-within:bg-white focus-within:ring-2 focus-within:ring-[#062c4f] transition">
                        <input type="text"
                               class="comment-input flex-1 bg-transparent border-0 outline-none text-sm py-1 placeholder-gray-500"
                               name="body"
                               placeholder="Write a comment..."
                               maxlength="2000"
                               autocomplete="off">
                        <button type="submit"
                                class="comment-send-btn w-8 h-8 rounded-full bg-[#062c4f] hover:bg-[#094a7d] text-white flex items-center justify-center flex-shrink-0 ml-1 transition disabled:opacity-50"
                                title="Send"
                                aria-label="Send comment">
                            <i class="bi bi-send-fill text-sm"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</article>