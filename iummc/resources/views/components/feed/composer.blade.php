@props(['categories'])

{{-- Trigger box — clicking opens the create post modal --}}
<div class="bg-white rounded-2xl shadow-sm mb-5 p-4">
    <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-[#062c4f] text-[#f6c343] flex items-center justify-center font-bold flex-shrink-0 text-base overflow-hidden">
            @if (auth()->user()->profile?->profile_photo)
                <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                     alt="{{ auth()->user()->full_name ?? auth()->user()->name }}"
                     class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name, 0, 1)) }}
            @endif
        </div>

        <button type="button"
                onclick="openCreatePostModal()"
                class="flex-1 text-left bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-full px-5 py-2.5 text-[15px] transition cursor-text">
            What's on your mind, {{ explode(' ', auth()->user()->full_name ?? auth()->user()->name)[0] }}?
        </button>
    </div>

    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-around">
        <button type="button" onclick="openCreatePostModal()"
                class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-100 transition flex-1">
            <i class="bi bi-image text-green-600 text-lg"></i>
            <span>Photo</span>
        </button>
        <button type="button" disabled
                class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-gray-400 cursor-not-allowed flex-1">
            <i class="bi bi-camera-video text-lg"></i>
            <span>Video</span>
        </button>
        <button type="button" disabled
                class="flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-gray-400 cursor-not-allowed flex-1">
            <i class="bi bi-camera-reels text-lg"></i>
            <span>Reel</span>
        </button>
    </div>
</div>