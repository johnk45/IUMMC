@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

    {{-- Page header --}}
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-600 mt-1">Overview of platform activity.</p>
    </div>

    {{-- Stats grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Total Users</span>
                <i class="bi bi-people-fill text-purple-600"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['users']) }}</p>
            <p class="text-xs text-gray-500 mt-1">
                <span class="text-green-600 font-semibold">+{{ $stats['signups_30d'] }}</span> last 30 days
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Posts</span>
                <i class="bi bi-file-post-fill text-blue-600"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['posts']) }}</p>
            <p class="text-xs text-gray-500 mt-1">
                <span class="text-green-600 font-semibold">+{{ $stats['posts_7d'] }}</span> last 7 days
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Comments</span>
                <i class="bi bi-chat-fill text-green-600"></i>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['comments']) }}</p>
            <p class="text-xs text-gray-500 mt-1">
                <span class="text-green-600 font-semibold">+{{ $stats['comments_7d'] }}</span> last 7 days
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 {{ $stats['pending_reports'] > 0 ? 'ring-2 ring-red-200' : '' }}">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Pending Reports</span>
                <i class="bi bi-flag-fill text-red-600"></i>
            </div>
            <p class="text-2xl font-bold {{ $stats['pending_reports'] > 0 ? 'text-red-600' : 'text-gray-900' }}">
                {{ number_format($stats['pending_reports']) }}
            </p>
            <p class="text-xs text-gray-500 mt-1">
                {{ $stats['pending_reports'] > 0 ? 'Needs attention' : 'All clear' }}
            </p>
        </div>

    </div>

    {{-- Activity chart --}}
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-gray-900">Posts created (last 7 days)</h2>
                <p class="text-xs text-gray-500">Daily posts published on IUMMC</p>
            </div>
        </div>

        <div class="flex items-end gap-2 h-40">
            @php $max = max($chart['data']) ?: 1; @endphp
            @foreach ($chart['labels'] as $i => $label)
                @php
                    $val = $chart['data'][$i];
                    $height = ($val / $max) * 100;
                @endphp
                <div class="flex-1 flex flex-col items-center justify-end gap-1 h-full">
                    <span class="text-xs font-semibold text-gray-700">{{ $val }}</span>
                    <div class="w-full bg-purple-600 rounded-t"
                         style="height: {{ max(4, $height) }}%; min-height: 4px;"></div>
                    <span class="text-[10px] text-gray-500">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Two columns: recent users + recent posts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

        {{-- Recent users --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">Recent users</h2>
                <a href="{{ route('admin.users') }}" class="text-xs text-purple-700 hover:underline font-semibold">
                    View all →
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($recentUsers as $u)
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden text-sm">
                            @if ($u->profile?->profile_photo)
                                <img src="{{ Storage::disk('public')->url($u->profile->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($u->full_name ?? $u->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $u->full_name ?? $u->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $u->university?->short_name ?? 'No university' }}</p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $u->created_at->diffForHumans(null, true) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No users yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent posts --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">Recent posts</h2>
                <a href="{{ route('admin.posts') }}" class="text-xs text-purple-700 hover:underline font-semibold">
                    View all →
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($recentPosts as $p)
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center font-bold flex-shrink-0 overflow-hidden text-sm">
                            {{ strtoupper(substr($p->user?->full_name ?? '?', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-900 line-clamp-2">{{ Str::limit($p->body, 80) }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $p->user?->full_name ?? 'Unknown' }} · {{ $p->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No posts yet.</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Pending reports --}}
    @if ($pendingReports->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">Pending reports</h2>
                <a href="{{ route('admin.reports') }}" class="text-xs text-purple-700 hover:underline font-semibold">
                    View all →
                </a>
            </div>

            <div class="space-y-3">
                @foreach ($pendingReports as $report)
                    <div class="flex items-start gap-3 p-3 bg-red-50/50 rounded-lg border border-red-100">
                        <i class="bi bi-flag-fill text-red-500 mt-0.5"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-900">
                                <strong>{{ $report->reporter?->full_name ?? 'Unknown' }}</strong>
                                reported content: <span class="capitalize">{{ str_replace('_', ' ', $report->reason) }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

@endsection