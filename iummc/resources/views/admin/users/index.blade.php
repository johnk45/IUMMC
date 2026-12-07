@extends('admin.layout')

@section('title', 'Users')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Users</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $users->total() }} {{ Str::plural('user', $users->total()) }} total</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            <div class="sm:col-span-2 relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name or email..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            </div>

            <select name="role"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All roles</option>
                <option value="student" @selected($role === 'student')>Student</option>
                <option value="mentor" @selected($role === 'mentor')>Mentor</option>
                <option value="university_admin" @selected($role === 'university_admin')>University Admin</option>
                <option value="content_manager" @selected($role === 'content_manager')>Content Manager</option>
                <option value="super_admin" @selected($role === 'super_admin')>Super Admin</option>
            </select>

            <select name="status"
                    class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option value="">All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                <option value="locked" @selected($status === 'locked')>Locked</option>
                <option value="verified" @selected($status === 'verified')>Verified</option>
            </select>
        </form>
    </div>

    {{-- Users table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide">User</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden md:table-cell">University</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Role</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide hidden sm:table-cell">Status</th>
                    <th class="text-right px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition cursor-pointer"
                        onclick="window.location.href='{{ route('admin.users.show', $u) }}'">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                                    @if ($u->profile?->profile_photo)
                                        <img src="{{ Storage::disk('public')->url($u->profile->profile_photo) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($u->full_name ?? $u->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-gray-900 truncate flex items-center gap-1">
                                        {{ $u->full_name ?? $u->name }}
                                        @if ($u->is_verified)
                                            <i class="bi bi-patch-check-fill text-blue-600 text-xs"></i>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 hidden md:table-cell">
                            {{ $u->university?->short_name ?? $u->university?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-sm hidden lg:table-cell">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                @switch($u->role)
                                    @case('super_admin') bg-red-100 text-red-700 @break
                                    @case('content_manager') bg-orange-100 text-orange-700 @break
                                    @case('university_admin') bg-blue-100 text-blue-700 @break
                                    @case('mentor') bg-purple-100 text-purple-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch">
                                {{ str_replace('_', ' ', $u->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            @if (! $u->is_active)
                                <span class="text-xs font-semibold text-gray-500"><i class="bi bi-circle-fill text-[8px]"></i> Inactive</span>
                            @else
                                <span class="text-xs font-semibold text-green-600"><i class="bi bi-circle-fill text-[8px]"></i> Active</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-xs text-gray-500">
                            {{ $u->created_at->diffForHumans(null, true) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-gray-500">
                            <i class="bi bi-search text-3xl text-gray-300 block mb-2"></i>
                            No users match your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($users->hasPages())
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif

@endsection