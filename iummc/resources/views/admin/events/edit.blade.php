@extends('admin.layout')

@section('title', 'Create Event')

@section('content')

    <a href="{{ route('admin.events') }}" class="inline-flex items-center gap-1 text-sm text-purple-700 hover:underline mb-4">
        <i class="bi bi-arrow-left"></i> Back to events
    </a>

        <h1 class="text-2xl font-bold text-gray-900 mb-5">Edit Event</h1>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4 text-sm">
            @foreach ($errors->all() as $e)
                <div>• {{ $e }}</div>
            @endforeach
        </div>
    @endif

      <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- Main form --}}
            <div class="lg:col-span-2 space-y-4">

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-4">Event details</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title',$event->title) }}" required maxlength="255"
                                   placeholder="e.g. IUMMC 2027 Annual Convention"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Short description</label>
                            <input type="text" name="short_description" value="{{ old('short_description',$event->short_description) }}" maxlength="500"
                                   placeholder="One-line summary shown on the event card"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full description</label>
                            <textarea name="description" rows="6" maxlength="5000"
                                      placeholder="Detailed information about the event…"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('description',$event->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                            <select name="category" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">-- Select --</option>
                                <option value="convention" @selected(old('category',$event->category) === 'convention')>Convention</option>
                                <option value="outreach" @selected(old('category',$event->category) === 'outreach')>Outreach</option>
                                <option value="training" @selected(old('category',$event->category) === 'training')>Training</option>
                                <option value="fellowship" @selected(old('category',$event->category) === 'fellowship')>Fellowship</option>
                                <option value="medical" @selected(old('category',$event->category) === 'medical')>Medical</option>
                                <option value="other" @selected(old('category',$event->category) === 'other')>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-4">When & where</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Starts at <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Ends at</label>
                            <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <p class="text-xs text-gray-500 mt-1">Leave empty for a single-day event</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Venue</label>
                            <input type="text" name="venue" value="{{ old('venue',$event->venue) }}" maxlength="255"
                                   placeholder="e.g. Kisii University Main Hall"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city',$event->city) }}" maxlength="100"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Country</label>
                            <input type="text" name="country" value="{{ old('country',$event->country) }}" maxlength="100"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-4">Publishing</h2>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="draft" @selected(old('status',$event->status) === 'draft')>Draft (hidden from users)</option>
                                <option value="published" @selected(old('status', $event->status) === 'published')>Published</option>
                                <option value="cancelled" @selected(old('status',$event->status) === 'cancelled')>Cancelled</option>
                                <option value="completed" @selected(old('status',$event->status) === 'completed')>Completed</option>
                            </select>
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$event->is_featured))
                                   class="w-4 h-4 rounded border-gray-300 text-purple-700 focus:ring-purple-500">
                            <span class="text-sm text-gray-700">Feature on events page</span>
                        </label>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Capacity</label>
                            <input type="number" name="capacity" value="{{ old('capacity',$event->capacity) }}" min="1" max="100000"
                                   placeholder="e.g. 500"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <p class="text-xs text-gray-500 mt-1">Optional — leave empty for unlimited</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-4">Cover photo</h2>

                    @if ($event->cover_photo)
                        <div class="mb-3">
                            <img src="{{ Storage::disk('public')->url($event->cover_photo) }}"
                                 class="w-full rounded-lg object-cover" style="max-height: 160px;">
                            <label class="flex items-center gap-2 mt-2 cursor-pointer text-sm text-red-600">
                                <input type="checkbox" name="remove_cover" value="1" class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                Remove current cover
                            </label>
                        </div>
                    @endif

                    <input type="file" name="cover_photo" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-sm file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">

                    <p class="text-xs text-gray-500 mt-2">JPG, PNG or WebP. Max 5 MB. Recommended size 1200×675.</p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.events') }}"
                       class="flex-1 text-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-lg transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 bg-purple-700 hover:bg-purple-800 text-white text-sm font-bold rounded-lg transition">
                        Save changes
                    </button>
                </div>

            </div>
        </div>
    </form>

@endsection