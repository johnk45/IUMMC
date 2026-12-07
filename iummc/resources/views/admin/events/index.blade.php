@extends('admin.layout')

@section('title', 'Events')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Events</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $events->total() }} {{ Str::plural('event', $events->total()) }}</p>
        </div>
        <a href="{{ route('admin.events.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-lg transition">
            <i class="bi bi-plus-lg"></i>
            Create event
        </a>
    </div>

    @if (session('status'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-4 text-sm">
            <i class="bi bi-check-circle-fill"></i> {{ session('status') }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            <div class="sm:col-span-2 relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search title, venue, city..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <select name="status"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All statuses</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
                <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
                <option value="completed" @selected($status === 'completed')>Completed</option>
            </select>

            <select name="category"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All categories</option>
                <option value="convention" @selected($category === 'convention')>Convention</option>
                <option value="outreach" @selected($category === 'outreach')>Outreach</option>
                <option value="training" @selected($category === 'training')>Training</option>
                <option value="fellowship" @selected($category === 'fellowship')>Fellowship</option>
                <option value="medical" @selected($category === 'medical')>Medical</option>
                <option value="other" @selected($category === 'other')>Other</option>
            </select>
        </form>
    </div>

    {{-- Events table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Event</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden md:table-cell">Date</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Category</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden sm:table-cell">RSVPs</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="text-right px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-700 text-white flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if ($event->cover_photo)
                                        <img src="{{ Storage::disk('public')->url($event->cover_photo) }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="bi bi-calendar-event"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-gray-900 truncate">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $event->location ?? 'No location' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 hidden md:table-cell">
                            {{ $event->starts_at->format('M j, Y') }}
                            @if ($event->ends_at && ! $event->starts_at->isSameDay($event->ends_at))
                                — {{ $event->ends_at->format('M j') }}
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                @switch($event->category)
                                    @case('convention') bg-purple-100 text-purple-700 @break
                                    @case('outreach') bg-blue-100 text-blue-700 @break
                                    @case('training') bg-green-100 text-green-700 @break
                                    @case('fellowship') bg-pink-100 text-pink-700 @break
                                    @case('medical') bg-red-100 text-red-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch">
                                {{ ucfirst($event->category) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm text-gray-900 font-semibold hidden sm:table-cell">
                            {{ $event->rsvps_count }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                @switch($event->status)
                                    @case('published') bg-green-100 text-green-700 @break
                                    @case('draft') bg-gray-100 text-gray-700 @break
                                    @case('cancelled') bg-red-100 text-red-700 @break
                                    @case('completed') bg-blue-100 text-blue-700 @break
                                @endswitch">
                                {{ ucfirst($event->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('events.show', $event) }}" target="_blank"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-600 transition"
                                   title="View on site">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.events.edit', $event) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-600 transition"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button"
                                        onclick="openDeleteModal({{ $event->id }}, '{{ addslashes($event->title) }}')"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg hover:bg-red-50 text-red-600 transition"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                            <i class="bi bi-calendar-x text-3xl text-gray-300 block mb-2"></i>
                            No events match your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($events->hasPages())
        <div class="mt-4">{{ $events->links() }}</div>
    @endif

    {{-- Delete modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 z-[9999]">
        <div class="absolute inset-0 bg-black/60" onclick="closeDeleteModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Delete event</h2>
                    <button type="button" onclick="closeDeleteModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form id="deleteForm" method="POST" class="p-5">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-red-700 mb-3">
                        Deleting "<span id="deleteEventTitle" class="font-semibold"></span>" soft-deletes the event. Attendee records are preserved for audit.
                    </p>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Reason</label>
                    <textarea name="reason" required rows="3" maxlength="500"
                              placeholder="Why is this event being deleted?"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                    <div class="flex items-center justify-end gap-2 mt-4">
                        <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-sm font-bold rounded-lg transition">
                            Delete event
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(eventId, eventTitle) {
            document.getElementById('deleteForm').action = `/admin/events/${eventId}`;
            document.getElementById('deleteEventTitle').textContent = eventTitle;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>

@endsection