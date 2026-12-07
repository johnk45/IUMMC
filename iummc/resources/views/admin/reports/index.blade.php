@extends('admin.layout')

@section('title', 'Reports')

@section('content')

    <div class="mb-5">
        <h1 class="text-2xl font-bold text-gray-900">Reports</h1>
        <p class="text-sm text-gray-600 mt-1">Review reported content and take action.</p>
    </div>

    {{-- Status tabs --}}
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
        <div class="flex overflow-x-auto border-b border-gray-100">
            @foreach (['pending' => 'Pending', 'reviewed' => 'Reviewed', 'dismissed' => 'Dismissed', 'actioned' => 'Actioned', 'all' => 'All'] as $key => $label)
                <a href="{{ route('admin.reports', array_filter(['status' => $key, 'reason' => $reason, 'type' => $type])) }}"
                   class="flex-1 whitespace-nowrap text-center py-3 text-sm font-semibold transition relative
                          {{ $status === $key ? 'text-purple-700 border-b-2 border-purple-700' : 'text-gray-600 hover:text-purple-700' }}">
                    {{ $label }}
                    <span class="ml-1 text-xs {{ $status === $key ? 'text-purple-700' : 'text-gray-400' }}">
                        ({{ $counts[$key] ?? 0 }})
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            <input type="hidden" name="status" value="{{ $status }}">

            <select name="reason"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All reasons</option>
                <option value="harassment" @selected($reason === 'harassment')>Harassment</option>
                <option value="spam" @selected($reason === 'spam')>Spam</option>
                <option value="inappropriate" @selected($reason === 'inappropriate')>Inappropriate</option>
                <option value="hate" @selected($reason === 'hate')>Hate / Abuse</option>
                <option value="fraud" @selected($reason === 'fraud')>Fraud</option>
                <option value="malicious_link" @selected($reason === 'malicious_link')>Malicious link</option>
                <option value="medical_misinformation" @selected($reason === 'medical_misinformation')>Medical misinformation</option>
                <option value="threats" @selected($reason === 'threats')>Threats</option>
                <option value="impersonation" @selected($reason === 'impersonation')>Impersonation</option>
                <option value="other" @selected($reason === 'other')>Other</option>
            </select>

            <select name="type"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All types</option>
                <option value="post" @selected($type === 'post')>Posts</option>
                <option value="comment" @selected($type === 'comment')>Comments</option>
                <option value="user" @selected($type === 'user')>Users</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold rounded-lg transition">
                Filter
            </button>
        </form>
    </div>

    {{-- Reports list --}}
    <div class="space-y-3">
        @forelse ($reports as $report)
            @php
                $targetLabel = match (true) {
                    $report->reportable instanceof \App\Models\Post    => 'Post',
                    $report->reportable instanceof \App\Models\Comment => 'Comment',
                    $report->reportable instanceof \App\Models\User    => 'User',
                    default                                             => 'Content',
                };

                $statusColors = [
                    'pending'   => 'bg-yellow-100 text-yellow-800',
                    'reviewed'  => 'bg-blue-100 text-blue-800',
                    'dismissed' => 'bg-gray-100 text-gray-700',
                    'actioned'  => 'bg-red-100 text-red-800',
                ];
            @endphp

            <a href="{{ route('admin.reports.show', $report) }}"
               class="block bg-white rounded-xl shadow-sm p-4 hover:bg-gray-50 transition border-l-4
                      {{ $report->status === 'pending' ? 'border-yellow-500' : '' }}
                      {{ $report->status === 'reviewed' ? 'border-blue-500' : '' }}
                      {{ $report->status === 'dismissed' ? 'border-gray-300' : '' }}
                      {{ $report->status === 'actioned' ? 'border-red-500' : '' }}">

                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-flag-fill"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold {{ $statusColors[$report->status] ?? 'bg-gray-100' }}">
                                {{ ucfirst($report->status) }}
                            </span>
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-purple-50 text-purple-700">
                                {{ $targetLabel }}
                            </span>
                            <span class="text-xs text-gray-500 capitalize">
                                {{ str_replace('_', ' ', $report->reason) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-900">
                            <strong>{{ $report->reporter?->full_name ?? 'Unknown' }}</strong> reported
                            {{ strtolower($targetLabel) }}
                            <span class="text-gray-500">· {{ $report->created_at->diffForHumans() }}</span>
                        </p>

                        @if ($report->details)
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2">"{{ $report->details }}"</p>
                        @endif
                    </div>

                    <i class="bi bi-chevron-right text-gray-400 flex-shrink-0"></i>
                </div>
            </a>
        @empty
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <i class="bi bi-flag text-4xl text-gray-300"></i>
                <p class="mt-3 text-gray-500 text-sm">
                    {{ $status === 'pending' ? 'No pending reports. All clear!' : 'No reports match your filters.' }}
                </p>
            </div>
        @endforelse
    </div>

    @if ($reports->hasPages())
        <div class="mt-4">{{ $reports->links() }}</div>
    @endif

@endsection