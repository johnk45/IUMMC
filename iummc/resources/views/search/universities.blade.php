<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[900px] mx-auto px-3 sm:px-4 mt-6">

            <div class="mb-5">
                <a href="{{ route('search', ['q' => $q]) }}" class="text-sm text-purple-700 hover:underline inline-flex items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Back to all results
                </a>
                <h1 class="text-xl font-bold text-gray-900 mt-2">Universities matching "{{ $q }}"</h1>
                <p class="text-sm text-gray-500">{{ $results->total() }} {{ Str::plural('result', $results->total()) }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                @forelse ($results as $uni)
                    <div class="flex items-center gap-3 px-4 py-4 border-b border-gray-100 last:border-b-0">
                        <div class="w-12 h-12 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-mortarboard-fill text-lg"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-900">{{ $uni->name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $uni->city ?? $uni->country }}
                                @if ($uni->users_count)
                                    · {{ $uni->users_count }} {{ $uni->users_count === 1 ? 'member' : 'members' }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-gray-500">No universities found for "{{ $q }}"</p>
                    </div>
                @endforelse
            </div>

            @if ($results->hasPages())
                <div class="mt-6">{{ $results->appends(['q' => $q])->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>