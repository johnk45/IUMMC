@extends('admin.layout')

@section('title', 'User: ' . ($user->full_name ?? $user->name))

@section('content')

    {{-- Back link --}}
    <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1 text-sm text-purple-700 hover:underline mb-4">
        <i class="bi bi-arrow-left"></i> Back to users
    </a>

    {{-- Flash messages --}}
    @if (session('status'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-4 text-sm">
            <i class="bi bi-check-circle-fill"></i> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4 text-sm">
            @foreach ($errors->all() as $e)
                <div>• {{ $e }}</div>
            @endforeach
        </div>
    @endif

    {{-- Header card --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-4">

        {{-- Cover --}}
        <div class="h-32 bg-gradient-to-br from-purple-700 to-purple-900"></div>

        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12">

                <div class="flex items-end gap-4">
                    <div class="w-24 h-24 rounded-full ring-4 ring-white bg-purple-700 text-white flex items-center justify-center text-3xl font-bold flex-shrink-0 overflow-hidden">
                        @if ($user->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url($user->profile->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->full_name ?? $user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="pb-2">
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                            {{ $user->full_name ?? $user->name }}
                            @if ($user->is_verified)
                                <i class="bi bi-patch-check-fill text-blue-600 text-lg"></i>
                            @endif
                        </h1>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    @if ($activeLock)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                            <i class="bi bi-lock-fill"></i> Locked
                        </span>
                    @endif
                    @if (! $user->is_active)
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-full">
                            Inactive
                        </span>
                    @endif
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                        @switch($user->role)
                            @case('super_admin') bg-red-100 text-red-700 @break
                            @case('content_manager') bg-orange-100 text-orange-700 @break
                            @case('university_admin') bg-blue-100 text-blue-700 @break
                            @case('mentor') bg-purple-100 text-purple-700 @break
                            @default bg-gray-100 text-gray-700
                        @endswitch">
                        {{ str_replace('_', ' ', $user->role) }}
                    </span>
                </div>
            </div>

            {{-- Profile details --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">University</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $user->university?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Course</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $user->profile?->course ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Joined</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $user->created_at->format('M j, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Last seen</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $user->last_seen_at?->diffForHumans() ?? 'Never' }}</p>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-5 gap-3 mt-6 pt-6 border-t border-gray-100">
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['posts'] }}</p>
                    <p class="text-xs text-gray-500">Posts</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['comments'] }}</p>
                    <p class="text-xs text-gray-500">Comments</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['followers'] }}</p>
                    <p class="text-xs text-gray-500">Followers</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['following'] }}</p>
                    <p class="text-xs text-gray-500">Following</p>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['friends'] }}</p>
                    <p class="text-xs text-gray-500">Friends</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Lock info --}}
    @if ($activeLock)
        <div class="bg-red-50 border border-red-200 rounded-xl shadow-sm p-4 mb-4">
            <div class="flex items-start gap-3">
                <i class="bi bi-lock-fill text-red-600 text-xl"></i>
                <div class="flex-1">
                    <p class="font-bold text-red-900">Account is locked</p>
                    <p class="text-sm text-red-700 mt-1">
                        <strong>Reason:</strong> {{ $activeLock->reason }}
                    </p>
                    <p class="text-sm text-red-700">
                        <strong>Locked by:</strong> {{ $activeLock->lockedBy?->full_name ?? 'Unknown' }}
                        · {{ $activeLock->locked_at->diffForHumans() }}
                    </p>
                    <p class="text-sm text-red-700">
                        <strong>Expires:</strong> {{ $activeLock->expires_at->format('M j, Y g:i A') }}
                        ({{ $activeLock->expires_at->diffForHumans() }})
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.users.unlock', $user) }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 bg-red-700 hover:bg-red-800 text-white text-xs font-bold rounded-lg transition">
                        Unlock now
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Actions --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

        {{-- Lock form --}}
        @if (! $activeLock && $user->role !== 'super_admin')
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-lock text-red-600"></i> Lock account
                </h2>
                <form method="POST" action="{{ route('admin.users.lock', $user) }}">
                    @csrf
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Duration (days)</label>
                            <input type="number"
                                   name="days"
                                   min="1"
                                   max="365"
                                   value="7"
                                   required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Reason</label>
                            <textarea name="reason"
                                      rows="3"
                                      required
                                      maxlength="500"
                                      placeholder="Explain why the account is being locked…"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full px-4 py-2 bg-red-700 hover:bg-red-800 text-white text-sm font-bold rounded-lg transition">
                            Lock account
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Quick actions --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="bi bi-gear text-purple-600"></i> Quick actions
            </h2>

            <div class="space-y-2">
                <form method="POST" action="{{ route('admin.users.verify', $user) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-between px-4 py-2.5 bg-gray-50 hover:bg-gray-100 rounded-lg transition text-sm font-semibold text-gray-700">
                        <span>
                            <i class="bi {{ $user->is_verified ? 'bi-patch-check-fill text-blue-600' : 'bi-patch-check' }} mr-2"></i>
                            {{ $user->is_verified ? 'Remove verification' : 'Verify user' }}
                        </span>
                        <i class="bi bi-chevron-right text-gray-400"></i>
                    </button>
                </form>

                @if ($user->role !== 'super_admin')
                    <form method="POST" action="{{ route('admin.users.active', $user) }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-between px-4 py-2.5 bg-gray-50 hover:bg-gray-100 rounded-lg transition text-sm font-semibold text-gray-700">
                            <span>
                                <i class="bi {{ $user->is_active ? 'bi-pause-circle' : 'bi-play-circle' }} mr-2"></i>
                                {{ $user->is_active ? 'Deactivate account' : 'Reactivate account' }}
                            </span>
                            <i class="bi bi-chevron-right text-gray-400"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Moderation history --}}
    @if ($recentLogs->isNotEmpty() || $lockHistory->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="bi bi-clock-history text-gray-600"></i> Moderation history
            </h2>

            @if ($lockHistory->isNotEmpty())
                <div class="mb-4">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-2">Account locks</p>
                    <div class="space-y-2">
                        @foreach ($lockHistory as $lock)
                            <div class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg">
                                <i class="bi bi-lock-fill text-red-500 text-sm mt-0.5"></i>
                                <div class="flex-1 text-sm">
                                    <p class="text-gray-900">
                                        {{ $lock->reason }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        By {{ $lock->lockedBy?->full_name ?? 'Unknown' }}
                                        · {{ $lock->locked_at->format('M j, Y') }}
                                        · {{ $lock->expires_at->format('M j, Y') }}
                                        @if ($lock->lifted_at)
                                            · Lifted {{ $lock->lifted_at->diffForHumans() }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($recentLogs->isNotEmpty())
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase mb-2">Recent actions</p>
                    <div class="space-y-2">
                        @foreach ($recentLogs as $log)
                            <div class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg">
                                <i class="bi bi-shield-check text-purple-500 text-sm mt-0.5"></i>
                                <div class="flex-1 text-sm">
                                    <p class="text-gray-900 capitalize">{{ str_replace('_', ' ', $log->action) }}</p>
                                    <p class="text-xs text-gray-500">
                                        By {{ $log->moderator?->full_name ?? 'Unknown' }}
                                        · {{ $log->created_at->diffForHumans() }}
                                        @if ($log->reason)
                                            · "{{ $log->reason }}"
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

@endsection