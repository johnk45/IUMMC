<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\ModerationLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminEventController extends Controller
{
    /**
     * List all events.
     */
    public function index(Request $request): View
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');
        $category = $request->query('category', '');

        $query = Event::query()
            ->with(['organizer.profile', 'organizer.university'])
            ->withCount('rsvps');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('venue', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $events = $query->orderByDesc('starts_at')->paginate(20)->withQueryString();

        return view('admin.events.index', compact('events', 'search', 'status', 'category'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('admin.events.create');
    }

    /**
     * Store a new event.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);

        $event = DB::transaction(function () use ($request, $validated) {
            $slug = $this->generateUniqueSlug($validated['title']);

            $coverPath = null;
            if ($request->hasFile('cover_photo')) {
                $coverPath = $request->file('cover_photo')->store('events/' . date('Y/m'), 'public');
            }

            $event = Event::create([
                'organizer_id'      => $request->user()->id,
                'title'             => $validated['title'],
                'slug'              => $slug,
                'description'       => $validated['description'] ?? null,
                'short_description' => $validated['short_description'] ?? null,
                'category'          => $validated['category'],
                'starts_at'         => $validated['starts_at'],
                'ends_at'           => $validated['ends_at'] ?? null,
                'venue'             => $validated['venue'] ?? null,
                'city'              => $validated['city'] ?? null,
                'country'           => $validated['country'] ?? null,
                'cover_photo'       => $coverPath,
                'capacity'          => $validated['capacity'] ?? null,
                'status'            => $validated['status'],
                'is_featured'       => $request->boolean('is_featured'),
            ]);

            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'verify_user', // Reusing existing action enum; extend later
                'target_type'  => Event::class,
                'target_id'    => $event->id,
                'reason'       => 'Event created: ' . $event->title,
            ]);

            return $event;
        });

        return redirect()->route('admin.events')
            ->with('status', 'Event created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Event $event): View
    {
        $event->load('organizer');

        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update an event.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validateEvent($request, $event);

        DB::transaction(function () use ($request, $validated, $event) {
            $data = [
                'title'             => $validated['title'],
                'description'       => $validated['description'] ?? null,
                'short_description' => $validated['short_description'] ?? null,
                'category'          => $validated['category'],
                'starts_at'         => $validated['starts_at'],
                'ends_at'           => $validated['ends_at'] ?? null,
                'venue'             => $validated['venue'] ?? null,
                'city'              => $validated['city'] ?? null,
                'country'           => $validated['country'] ?? null,
                'capacity'          => $validated['capacity'] ?? null,
                'status'            => $validated['status'],
                'is_featured'       => $request->boolean('is_featured'),
            ];

            // New slug if title changed
            if ($validated['title'] !== $event->title) {
                $data['slug'] = $this->generateUniqueSlug($validated['title'], $event->id);
            }

            // New cover
            if ($request->hasFile('cover_photo')) {
                if ($event->cover_photo) {
                    Storage::disk('public')->delete($event->cover_photo);
                }
                $data['cover_photo'] = $request->file('cover_photo')->store('events/' . date('Y/m'), 'public');
            }

            // Remove cover
            if ($request->boolean('remove_cover') && $event->cover_photo) {
                Storage::disk('public')->delete($event->cover_photo);
                $data['cover_photo'] = null;
            }

            $event->update($data);
        });

        return redirect()->route('admin.events')
            ->with('status', 'Event updated successfully.');
    }

    /**
     * Soft-delete an event.
     */
    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($event, $request) {
            ModerationLog::create([
                'moderator_id' => $request->user()->id,
                'action'       => 'delete_post',
                'target_type'  => Event::class,
                'target_id'    => $event->id,
                'reason'       => $request->input('reason'),
                'metadata'     => [
                    'title'    => $event->title,
                    'rsvp_count' => $event->rsvp_count,
                ],
            ]);

            $event->delete();
        });

        return redirect()->route('admin.events')
            ->with('status', 'Event deleted.');
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    protected function validateEvent(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description'       => ['nullable', 'string', 'max:5000'],
            'category'          => ['required', 'in:convention,outreach,training,fellowship,medical,other'],
            'starts_at'         => ['required', 'date'],
            'ends_at'           => ['nullable', 'date', 'after_or_equal:starts_at'],
            'venue'             => ['nullable', 'string', 'max:255'],
            'city'              => ['nullable', 'string', 'max:100'],
            'country'           => ['nullable', 'string', 'max:100'],
            'capacity'          => ['nullable', 'integer', 'min:1', 'max:100000'],
            'status'            => ['required', 'in:draft,published,cancelled,completed'],
            'is_featured'       => ['nullable', 'boolean'],
            'cover_photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover'      => ['nullable', 'boolean'],
        ]);
    }

    protected function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (
            Event::withTrashed()
                ->where('slug', $slug)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}