<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="max-w-[800px] mx-auto px-3 sm:px-4 mt-6">

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h1 class="text-xl font-bold text-gray-900">Notifications</h1>
                    <button type="button" id="markAllReadPage" class="text-sm text-purple-700 hover:underline font-semibold">
                        Mark all as read
                    </button>
                </div>

                {{-- Tabs --}}
                <div class="flex border-b border-gray-100">
                    <a href="{{ route('notifications.index', ['tab' => 'all']) }}"
                       class="flex-1 text-center py-3 font-semibold text-sm transition
                              {{ $tab === 'all' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                        All
                    </a>
                    <a href="{{ route('notifications.index', ['tab' => 'unread']) }}"
                       class="flex-1 text-center py-3 font-semibold text-sm transition
                              {{ $tab === 'unread' ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                        Unread
                    </a>
                </div>

                {{-- List --}}
                <div class="divide-y divide-gray-100">
                    @forelse ($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isRead = $notification->read_at !== null;
                            $initial = strtoupper(substr($data['actor_name'] ?? '?', 0, 1));
                        @endphp

                        <a href="{{ $data['url'] ?? '#' }}"
                           class="notification-row flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition
                                  {{ $isRead ? 'opacity-75' : 'bg-purple-50/30' }}"
                           data-notification-id="{{ $notification->id }}">

                            <div class="w-11 h-11 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0">
                                {{ $initial }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900 leading-snug">
                                    {{ $data['message'] ?? 'New notification' }}
                                </p>
                                @if (!empty($data['comment']))
                                    <p class="text-xs text-gray-600 mt-1">"{{ $data['comment'] }}"</p>
                                @elseif (!empty($data['reply']))
                                    <p class="text-xs text-gray-600 mt-1">"{{ $data['reply'] }}"</p>
                                @elseif (!empty($data['prayer_request']))
                                    <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">{{ $data['prayer_request'] }}</p>
                                @elseif (!empty($data['post_body']))
                                    <p class="text-xs text-gray-600 mt-1">on "{{ $data['post_body'] }}…"</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>

                            @if (! $isRead)
                                <span class="w-2.5 h-2.5 rounded-full bg-purple-700 flex-shrink-0 mt-2"></span>
                            @endif
                        </a>
                    @empty
                        <div class="py-16 text-center">
                            <i class="bi bi-bell-slash text-5xl text-gray-300"></i>
                            <p class="mt-3 text-lg font-semibold text-gray-600">No notifications</p>
                            <p class="text-sm text-gray-500 mt-1">
                                @if ($tab === 'unread')
                                    You're all caught up!
                                @else
                                    When someone likes your posts, comments, or follows you, you'll see it here.
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if ($notifications->hasPages())
                    <div class="px-5 py-3 border-t border-gray-100">
                        {{ $notifications->appends(['tab' => $tab])->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            // Mark as read when clicking a row
            document.querySelectorAll('.notification-row').forEach(row => {
                row.addEventListener('click', function (event) {
                    event.preventDefault();
                    const id = row.dataset.notificationId;
                    if (!id) {
                        window.location.href = row.href;
                        return;
                    }

                    fetch(`/notifications/${id}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => {
                        if (!response.ok) throw new Error(`Mark notification read failed (${response.status})`);
                        window.location.href = row.href;
                    })
                    .catch(err => {
                        console.error('Mark notification read failed:', err);
                        window.location.href = row.href;
                    });
                });
            });

            // Mark all as read button
            document.getElementById('markAllReadPage')?.addEventListener('click', function () {
                fetch("{{ route('notifications.readAll') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                })
                .then(r => {
                    if (!r.ok) throw new Error(`Mark all notifications read failed (${r.status})`);
                    return r.json();
                })
                .then(() => window.location.reload())
                .catch(err => console.error('Mark all read failed:', err));
            });
        });
    </script>
</x-app-layout>