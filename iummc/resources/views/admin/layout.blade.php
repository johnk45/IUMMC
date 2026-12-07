<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>IUMMC Admin | @yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Lato:ital,wght@0,300;0,400;0,700;0,900&family=Noto+Sans:wght@400;600;700&display=swap');

        body {
            font-family: 'Noto Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-style: normal;
        }

        body *, em, i {
            font-style: normal !important;
        }
    </style>
</head>
<body class="bg-[#f4f6f8] min-h-screen">

    {{-- Top bar --}}
    <div class="bg-purple-700 text-white px-4 py-3 shadow-sm sticky top-0 z-30">
        <div class="max-w-[1400px] mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">
                    IUMMC <span class="text-purple-200 font-semibold text-sm">Admin</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="text-sm text-purple-100 hover:text-white transition">
                    <i class="bi bi-house-fill"></i> View Site
                </a>
                <span class="text-sm text-purple-100">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->full_name ?? auth()->user()->name }}
                </span>
            </div>
        </div>
    </div>

    {{-- Page content --}}
    <div class="max-w-[1400px] mx-auto px-3 sm:px-4 py-6">
        <div class="flex gap-6">

            {{-- Sidebar --}}
            <aside class="hidden lg:block w-60 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm p-3 sticky top-[88px]">
                    <div class="px-3 py-2 mb-2">
                        <p class="text-xs uppercase tracking-wide text-gray-500 font-bold">Admin Panel</p>
                    </div>

                    <nav class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition
                                  {{ request()->routeIs('admin.dashboard') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-speedometer2 text-lg"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('admin.users') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition
                                  {{ request()->routeIs('admin.users*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-people text-lg"></i>
                            Users
                        </a>

                        <a href="{{ route('admin.posts') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition
                                  {{ request()->routeIs('admin.posts*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-file-post text-lg"></i>
                            Posts
                        </a>

                                             <a href="{{ route('admin.reports') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition
                                  {{ request()->routeIs('admin.reports*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-flag text-lg"></i>
                            Reports
                        </a>

                        <a href="{{ route('admin.events') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition
                                  {{ request()->routeIs('admin.events*') ? 'bg-purple-50 text-purple-700' : 'text-gray-700 hover:bg-gray-50' }}">
                            <i class="bi bi-calendar-event text-lg"></i>
                            Events
                        </a>
                    </nav>
                </div>
            </aside>


            {{-- Content --}}
            <main class="flex-1 min-w-0">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
