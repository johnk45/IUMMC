<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[900px] mx-auto px-3 sm:px-4 mt-6">

            {{-- Back link --}}
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-sm text-purple-700 hover:underline mb-4">
                <i class="bi bi-arrow-left"></i> Back to events
            </a>

            {{-- Hero --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-4">
                <div class="relative h-56 sm:h-72 overflow-hidden">
                    @if ($event->cover_photo)
                        <img src="{{ Storage::disk('public')->url($event->cover_photo) }}"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-purple-700 via-purple-800 to-purple-900"></div>
                    @endif

                    <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-6 text-white">
                        @php
                            $categoryColors = [
                                'convention' => 'bg-purple-500',
                                'outreach'   => 'bg-blue-500',
                                'training'   => 'bg-green-500',
                                'fellowship' => 'bg-pink-500',
                                'medical'    => 'bg-red-500',
                                'other'      => 'bg-gray-500',
                            ];
                        @endphp

                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $categoryColors[$event->category] ?? 'bg-gray-500' }} mb-2">
                            {{ ucfirst($event->category) }}
                        </span>

                        <h1 class="text-2xl sm:text-3xl font-bold leading-tight">{{ $event->title }}</h1>

                        @if ($event->short_description)
                            <p class="text-sm opacity-90 mt-1">{{ $event->short_description }}</p>
                        @endif
                    </div>
                </div>

                {{-- Key info --}}
                <div class="px-5 sm:px-6 py-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Date</p>
                            <p class="text-sm font-bold text-gray-900">{{ $event->date_range }}</p>
                        </div>
                    </div>

                    @if ($event->location)
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Location</p>
                                <p class="text-sm font-bold text-gray-900">{{ $event->location }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($event->capacity)
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Capacity</p>
                                <p class="text-sm font-bold text-gray-900">
                                    {{ $event->rsvp_count }} / {{ $event->capacity }}
                                    @if ($event->isFull())
                                        <span class="text-red-600 font-semibold text-xs ml-1">FULL</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- RSVP section --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6 mb-4" id="rsvpSection">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            @if ($event->isPast())
                                This event has ended
                            @else
                                Will you attend?
                            @endif
                        </h2>
                        <p class="text-sm text-gray-600 mt-1" id="rsvpCounts">
                            <span class="font-semibold text-purple-700">{{ $counts['going'] }}</span> going
                            · <span class="font-semibold">{{ $counts['interested'] }}</span> interested
                        </p>
                    </div>

                    @if (! $event->isPast())
                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button"
                                    id="goingBtn"
                                    data-status="going"
                                    class="rsvp-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition
                                           {{ $userRsvp?->status === 'going'
                                               ? 'bg-purple-700 text-white shadow-sm'
                                               : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                                <i class="bi {{ $userRsvp?->status === 'going' ? 'bi-check-circle-fill' : 'bi-check-circle' }}"></i>
                                Going
                            </button>

                            <button type="button"
                                    id="interestedBtn"
                                    data-status="interested"
                                    class="rsvp-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition
                                           {{ $userRsvp?->status === 'interested'
                                               ? 'bg-purple-700 text-white shadow-sm'
                                               : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }}">
                                <i class="bi {{ $userRsvp?->status === 'interested' ? 'bi-star-fill' : 'bi-star' }}"></i>
                                Interested
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Attendees --}}
                @if ($going->isNotEmpty())
                    <div class="mt-5 pt-5 border-t border-gray-100">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                            {{ $counts['going'] }} {{ $counts['going'] === 1 ? 'person is' : 'people are' }} going
                        </p>
                        <div class="flex items-center gap-2 flex-wrap">
                            @foreach ($going as $rsvp)
                                <a href="{{ route('profile.show', $rsvp->user) }}"
                                   class="flex items-center gap-2 px-2 py-1 rounded-full bg-gray-50 hover:bg-purple-50 transition"
                                   title="{{ $rsvp->user?->full_name ?? 'Unknown' }}">
                                    <div class="w-7 h-7 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold text-xs overflow-hidden">
                                        @if ($rsvp->user?->profile?->profile_photo)
                                            <img src="{{ Storage::disk('public')->url($rsvp->user->profile->profile_photo) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($rsvp->user?->full_name ?? '?', 0, 1)) }}
                                        @endif
                                    </div>
                                    <span class="text-xs font-semibold text-gray-700">
                                        {{ $rsvp->user?->full_name ?? 'Unknown' }}
                                    </span>
                                </a>
                            @endforeach

                            @if ($counts['going'] > $going->count())
                                <span class="text-xs text-gray-500 font-semibold">
                                    +{{ $counts['going'] - $going->count() }} more
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Description --}}
            @if ($event->description)
                <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6 mb-4">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">About this event</h2>
                    <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $event->description }}</p>
                </div>
            @endif

            {{-- Organizer --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-3">Organized by</h2>
                <a href="{{ route('profile.show', $event->organizer) }}" class="flex items-center gap-3 hover:bg-gray-50 rounded-lg p-2 -m-2 transition">
                    <div class="w-12 h-12 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold overflow-hidden">
                        @if ($event->organizer?->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url($event->organizer->profile->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($event->organizer?->full_name ?? '?', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $event->organizer?->full_name ?? 'Unknown' }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $event->organizer?->university?->name ?? '' }}
                        </p>
                    </div>
                </a>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const eventSlug = @json($event->slug);
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;
            const countsEl = document.getElementById('rsvpCounts');
            const goingBtn = document.getElementById('goingBtn');
            const interestedBtn = document.getElementById('interestedBtn');

            if (!goingBtn || !interestedBtn) return;

            function updateUI(data) {
                // Update counts
                if (countsEl) {
                    countsEl.innerHTML = `<span class="font-semibold text-purple-700">${data.going_count}</span> going · <span class="font-semibold">${data.interested_count}</span> interested`;
                }

                // Reset both buttons to inactive
                [goingBtn, interestedBtn].forEach(btn => {
                    btn.classList.remove('bg-purple-700', 'text-white', 'shadow-sm');
                    btn.classList.add('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
                });

                // Icon reset
                goingBtn.querySelector('i').className = 'bi bi-check-circle';
                interestedBtn.querySelector('i').className = 'bi bi-star';

                // Activate current
                if (data.is_going) {
                    goingBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
                    goingBtn.classList.add('bg-purple-700', 'text-white', 'shadow-sm');
                    goingBtn.querySelector('i').className = 'bi bi-check-circle-fill';
                } else if (data.is_interested) {
                    interestedBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
                    interestedBtn.classList.add('bg-purple-700', 'text-white', 'shadow-sm');
                    interestedBtn.querySelector('i').className = 'bi bi-star-fill';
                }
            }

            function sendRsvp(btn) {
                const status = btn.dataset.status;
                btn.disabled = true;

                fetch(`/events/${eventSlug}/rsvp`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify({ status }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    updateUI(data);
                })
                .catch(err => {
                    console.error('RSVP failed:', err);
                    alert('Something went wrong. Please try again.');
                })
                .finally(() => btn.disabled = false);
            }

            goingBtn.addEventListener('click', () => sendRsvp(goingBtn));
            interestedBtn.addEventListener('click', () => sendRsvp(interestedBtn));
        })();
    </script>
    @endpush
</x-app-layout>
