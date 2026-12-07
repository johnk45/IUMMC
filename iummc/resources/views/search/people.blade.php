<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[900px] mx-auto px-3 sm:px-4 mt-6">

            <div class="mb-5">
                <a href="{{ route('search', ['q' => $q]) }}" class="text-sm text-purple-700 hover:underline inline-flex items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Back to all results
                </a>
                <h1 class="text-xl font-bold text-gray-900 mt-2">People matching "{{ $q }}"</h1>
                <p class="text-sm text-gray-500">{{ $results->total() }} {{ Str::plural('result', $results->total()) }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                @forelse ($results as $person)
                    <a href="{{ route('profile.show', $person) }}"
                       class="flex items-center gap-3 px-4 py-4 hover:bg-gray-50 transition border-b border-gray-100 last:border-b-0">
                        <div class="w-12 h-12 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                            @if ($person->profile?->profile_photo)
                                <img src="{{ Storage::disk('public')->url($person->profile->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($person->full_name ?? $person->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-900 truncate">
                                {{ $person->full_name ?? $person->name }}
                                @if ($person->is_verified)
                                    <i class="bi bi-patch-check-fill text-blue-600 text-xs"></i>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500 truncate">{{ $person->university?->name ?? 'No university' }}</p>
                        </div>
                    </a>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-gray-500">No people found for "{{ $q }}"</p>
                    </div>
                @endforelse
            </div>

            @if ($results->hasPages())
                <div class="mt-6">{{ $results->appends(['q' => $q])->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>