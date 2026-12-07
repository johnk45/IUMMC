<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[800px] mx-auto px-3 sm:px-4 mt-6">

            <div class="mb-5">
                <a href="{{ route('search', ['q' => $q]) }}" class="text-sm text-purple-700 hover:underline inline-flex items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Back to all results
                </a>
                <h1 class="text-xl font-bold text-gray-900 mt-2">Posts matching "{{ $q }}"</h1>
                <p class="text-sm text-gray-500">{{ $results->total() }} {{ Str::plural('result', $results->total()) }}</p>
            </div>

            @forelse ($results as $post)
                <x-feed.post-card :post="$post" />
            @empty
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-gray-500">No posts found for "{{ $q }}"</p>
                </div>
            @endforelse

            @if ($results->hasPages())
                <div class="mt-6">{{ $results->appends(['q' => $q])->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>