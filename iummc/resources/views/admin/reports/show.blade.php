@extends('admin.layout')

@section('title', 'Report #' . $report->id)

@section('content')

    <a href="{{ route('admin.reports') }}" class="inline-flex items-center gap-1 text-sm text-purple-700 hover:underline mb-4">
        <i class="bi bi-arrow-left"></i> Back to reports
    </a>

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

    @php
        $target = $report->reportable;
        $targetType = match (true) {
            $target instanceof \App\Models\Post    => 'Post',
            $target instanceof \App\Models\Comment => 'Comment',
            $target instanceof \App\Models\User    => 'User',
            default                                 => 'Content',
        };
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Main --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Report info --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center">
                        <i class="bi bi-flag-fill"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-gray-900">Report #{{ $report->id }}</h1>
                        <p class="text-xs text-gray-500">
                            {{ $report->created_at->format('M j, Y · g:i A') }}
                            · {{ $report->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="ml-auto inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                        @switch($report->status)
                            @case('pending') bg-yellow-100 text-yellow-800 @break
                            @case('reviewed') bg-blue-100 text-blue-800 @break
                            @case('dismissed') bg-gray-100 text-gray-700 @break
                            @case('actioned') bg-red-100 text-red-800 @break
                        @endswitch">
                        {{ ucfirst($report->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm border-t border-gray-100 pt-3 mt-3">
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Reason</p>
                        <p class="font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $report->reason) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase">Target type</p>
                        <p class="font-semibold text-gray-900">{{ $targetType }}</p>
                    </div>
                </div>

                @if ($report->details)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-500 uppercase mb-1">Details</p>
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $report->details }}</p>
                    </div>
                @endif

                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase mb-1">Reported by</p>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold text-sm overflow-hidden">
                            @if ($report->reporter?->profile?->profile_photo)
                                <img src="{{ Storage::disk('public')->url($report->reporter->profile->profile_photo) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($report->reporter?->full_name ?? '?', 0, 1)) }}
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-gray-900">{{ $report->reporter?->full_name ?? 'Unknown' }}</p>
                    </div>
                </div>
            </div>

            {{-- Reported content preview --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="font-bold text-gray-900 mb-3">Reported content</h2>

                @if (! $target)
                    <div class="p-6 bg-gray-50 rounded-lg text-center text-gray-500 text-sm">
                        The reported content has been deleted or no longer exists.
                    </div>
                @elseif ($target instanceof \App\Models\Post)
                    <div class="border border-gray-200 rounded-lg p-3">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($target->user?->full_name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $target->user?->full_name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">{{ $target->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="ml-auto text-xs px-2 py-0.5 rounded-full font-semibold
                                {{ $target->status === 'hidden' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ ucfirst($target->status) }}
                            </span>
                        </div>

                        @if ($target->body)
                            <p class="text-sm text-gray-800 whitespace-pre-line line-clamp-4">{{ $target->body }}</p>
                        @endif

                        @if ($target->media->isNotEmpty())
                            <div class="grid grid-cols-3 gap-1 mt-2">
                                @foreach ($target->media->take(3) as $m)
                                    <img src="{{ $m->url }}" class="w-full aspect-square object-cover rounded cursor-pointer"
                                         onclick="window.open('{{ $m->url }}', '_blank')">
                                @endforeach
                            </div>
                        @endif

                        <div class="flex gap-2 mt-3">
                            <a href="{{ route('admin.posts.show', $target) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                                <i class="bi bi-eye"></i>
                                Open in Posts
                            </a>
                        </div>
                    </div>
                @elseif ($target instanceof \App\Models\Comment)
                    <div class="border border-gray-200 rounded-lg p-3">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($target->user?->full_name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $target->user?->full_name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">{{ $target->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="ml-auto text-xs px-2 py-0.5 rounded-full font-semibold
                                {{ $target->status === 'hidden' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ ucfirst($target->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $target->body }}</p>
                    </div>
                @elseif ($target instanceof \App\Models\User)
                    <div class="border border-gray-200 rounded-lg p-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold overflow-hidden">
                                @if ($target->profile?->profile_photo)
                                    <img src="{{ Storage::disk('public')->url($target->profile->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($target->full_name ?? '?', 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $target->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $target->email }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.users.show', $target) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition mt-3">
                            <i class="bi bi-person"></i>
                            Open user profile
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar — actions --}}
        <div class="space-y-4">

            @if ($report->status === 'pending')
                {{-- Action: hide content + mark actioned --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-shield-fill-check text-purple-700"></i>
                        Take action
                    </h2>
                    <form method="POST" action="{{ route('admin.reports.action', $report) }}">
                        @csrf
                        <label class="block text-xs font-semibold text-gray-700 mb-1">What action was taken?</label>
                        <textarea name="action_taken" required rows="3" maxlength="500"
                                  placeholder="e.g. Hidden — violates community guidelines on medical misinformation"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none mb-2"></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-bold rounded-lg transition">
                            Hide content & action
                        </button>
                    </form>
                </div>

                {{-- Dismiss --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-x-circle text-gray-500"></i>
                        No violation
                    </h2>
                    <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}">
                        @csrf
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Note (optional)</label>
                        <input type="text" name="note" maxlength="500" placeholder="Why is this not a violation?"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-lg transition">
                            Dismiss report
                        </button>
                    </form>
                </div>

                {{-- Mark reviewed --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-bookmark text-blue-600"></i>
                        Reviewed (keep content)
                    </h2>
                    <p class="text-xs text-gray-500 mb-2">Mark as reviewed without taking action or dismissing.</p>
                    <form method="POST" action="{{ route('admin.reports.reviewed', $report) }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 text-sm font-bold rounded-lg transition">
                            Mark reviewed
                        </button>
                    </form>
                </div>
            @else
                {{-- Already resolved --}}
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h2 class="font-bold text-gray-900 mb-3">Resolved</h2>
                    <p class="text-sm text-gray-600">
                        Status: <strong class="capitalize">{{ $report->status }}</strong>
                    </p>
                    @if ($report->reviewer)
                        <p class="text-xs text-gray-500 mt-1">
                            By {{ $report->reviewer->full_name ?? 'Unknown' }}
                            · {{ $report->reviewed_at?->format('M j, Y') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </div>

@endsection