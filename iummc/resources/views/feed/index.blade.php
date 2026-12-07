<x-app-layout>
    <style>
        .feed-home-page {
            --home-purple: #6d28d9;
            --home-purple-dark: #5b21b6;
            --home-text: #17141f;
            --home-muted: #706b7b;
            --home-border: #e9e6ed;
            --home-surface: #fff;
            --home-shadow: 0 4px 16px rgba(31, 23, 45, .035);
            color: var(--home-text);
        }

        .feed-home-page .feed-welcome {
            display: flex;
            min-height: 86px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin: 2px 0 24px;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .feed-home-page .feed-welcome-copy { flex: 1 1 auto; min-width: 0; }

        .feed-home-page .feed-welcome .feed-welcome-greeting {
            display: block;
            margin-bottom: 7px;
            color: var(--home-purple-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .feed-home-page .feed-welcome h1 {
            margin: 0 0 6px;
            color: var(--home-text);
            font-size: clamp(24px, 2.2vw, 31px);
            font-weight: 700;
            letter-spacing: -.045em;
            line-height: 1.15;
        }

        .feed-home-page .feed-welcome p {
            margin: 0;
            color: var(--home-muted);
            font-size: 14px;
            line-height: 1.55;
        }

        .feed-home-page .profile-card { display: none; }

        .feed-home-page .left-sidebar {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        .sidebar-card {
            margin-bottom: 20px;
            padding: 17px;
            background: var(--home-surface);
        }

        .feed-home-page .sidebar-card,
        .feed-home-page .upcoming-events {
            border: 1px solid var(--home-border);
            border-radius: 15px;
            box-shadow: var(--home-shadow);

        }

        .feed-home-page .left-sidebar > .sidebar-card:nth-child(2) {
            margin-bottom: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .feed-home-page .menu-item {
            min-height: 31px;
            margin-bottom: 2px;
            padding: 0 12px;
            border-radius: 11px;
            color: var(--home-text);
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
        }

        .feed-home-page .menu-item i { color: #706b7b; }

        .feed-home-page .left-sidebar > .sidebar-card:nth-child(2) .menu-item:first-child {
            min-height: 46px;
            margin-bottom: 6px;
            background: #ede9fe;
            color: var(--home-purple-dark);
        }

        .feed-home-page .left-sidebar > .sidebar-card:nth-child(2) .menu-item:first-child i {
            color: var(--home-purple);
        }

        .feed-home-page .group-sidebar {
            margin-bottom: 4px;
            padding: 21px 0 0;
            border: 0;
            border-top: 1px solid var(--home-border);
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .feed-home-page .right-sidebar-card {
            margin: 20px 0;
            padding: 17px;
            background: var(--home-surface);
        }

        .feed-home-page .right-sidebar-card .sidebar-section-heading {
            margin-bottom: 10px;
        }

        .feed-home-page .online-person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 8px 0;
        }

        .feed-home-page .online-person + .online-person,
        .feed-home-page .suggested-group + .suggested-group {
            border-top: 1px solid #f0edf3;
        }

        .feed-home-page .online-person-avatar {
            position: relative;
            display: inline-flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            overflow: visible;
            border-radius: 50%;
            background: #f0eafe;
            color: var(--home-purple-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .feed-home-page .online-person-avatar img {
            width: 100%;
            height: 100%;
            border-radius: inherit;
            object-fit: cover;
        }

        .feed-home-page .online-person-avatar::after {
            position: absolute;
            right: -1px;
            bottom: 0;
            width: 11px;
            height: 11px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #22c55e;
            content: "";
        }

        .feed-home-page .online-person-info,
        .feed-home-page .suggested-group-info {
            display: flex;
            min-width: 0;
            flex-direction: column;
        }

        .feed-home-page .online-person-info strong,
        .feed-home-page .suggested-group-info strong {
            overflow: hidden;
            color: var(--home-text);
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .feed-home-page .online-person-info small,
        .feed-home-page .suggested-group-info small {
            color: var(--home-muted);
            font-size: 10px;
        }

        .feed-home-page .suggested-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 0;
        }

        .feed-home-page .suggested-group-icon {
            display: inline-flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #f0eafe;
            color: var(--home-purple);
            font-size: 15px;
        }

        .feed-home-page .sidebar-section-heading h2 {
            color: var(--home-text);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .feed-home-page .right-sidebar {
            justify-self: end;
            gap:20px;
        }

        .feed-home-page .right-sidebar > * {
            min-width: 0;
            margin: 0 !important;

        }

        .feed-home-page .right-sidebar > section:not(.featured-community) {
            border: 1px solid var(--home-border);
            border-radius: 15px;
            background-color: var(--home-surface);
            box-shadow: var(--home-shadow);
        }

        .feed-home-page .right-sidebar > .upcoming-events,
        .feed-home-page .right-sidebar > section:not(.featured-community) {
            padding: 17px;
        }

        .feed-home-page .sidebar-section-heading h2 {
            text-transform: uppercase;
        }

        .feed-home-page .event-date-tile {
            border-radius: 10px;
            background: #f0eafe;
            color: var(--home-purple-dark);
        }

        .feed-home-page .community-info strong { color: var(--home-text); }
        .feed-home-page .community-info small { color: var(--home-muted); }
        .feed-home-page .sidebar-footer { color: #98939f; }

        .feed-home-page .left-sidebar > .sidebar-footer {
            margin-top: 14px;
        }

        .feed-home-page .feed-welcome-verse {
            display: flex;
            flex: 0 0 178px;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            padding: 14px 16px;
            border: 1px solid rgba(109, 40, 217, .12);
            border-radius: 13px;
            background: rgba(255, 255, 255, .76);
        }

        .feed-home-page .feed-welcome-verse strong {
            color: var(--home-purple-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .feed-home-page .feed-welcome-verse span {
            color: var(--home-muted);
            font-size: 11px;
        }

        .feed-home-page .feed-section-heading {
            margin: 22px 3px 10px;
            color: var(--home-text);
            font-size: 15px;
            font-weight: 700;
        }

        .feed-home-page .featured-community {
            margin: 0;
            border: 1px solid var(--home-border);
            background: #fff;
            box-shadow: var(--home-shadow);
            color: var(--home-text);
        }

        .feed-home-page .featured-community > p:first-of-type,
        .feed-home-page .featured-community h2 {
            color: var(--home-text);
        }

        .feed-home-page .featured-community-description,
        .feed-home-page .featured-community-members {
            color: var(--home-muted);
        }

        .feed-home-page #feedContainer > .bg-white,
        .feed-home-page #feedContainer > article {
            border: 1px solid var(--home-border);
            border-radius: 16px;
            box-shadow: var(--home-shadow);
        }

        @media (max-width: 991px) {
            .feed-home-page .feed-welcome {
                min-height: 86px;
            }
        }

        @media (max-width: 575px) {
            .feed-home-page .feed-welcome {
                gap: 12px;
            }

            .feed-home-page .feed-welcome h1 { font-size: 23px; }
            .feed-home-page .feed-welcome p { font-size: 13px; }
            .feed-home-page .feed-welcome-verse { display: none; }
        }
    </style>

    <div class="container-fluid main-container feed-home-page">

        <div class="row g-4">

            {{-- LEFT SIDEBAR --}}
            <div class="col-lg-3 left-sidebar">
                <div class="sidebar-card profile-card">
                    <div class="sidebar-profile-avatar" style="width:85px;height:85px;border-radius:50%;position:relative;background:#062c4f;color:#f6c343;
                                display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;
                                margin:0 auto;border:4px solid #f6c343;">
                        @if (auth()->user()->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                                 alt="{{ auth()->user()->full_name ?? auth()->user()->name }}"
                                 style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                        @else
                            {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name, 0, 1)) }}
                        @endif
                        <span class="online-indicator" aria-label="Online"></span>
                    </div>

                    <h5>{{ auth()->user()->full_name ?? auth()->user()->name }}</h5>

                    <div class="university">
                        {{ auth()->user()->university->name ?? 'No university set' }}
                    </div>
                    <div class="university">
                        {{ auth()->user()->role }}
                    </div>
                </div>

                <div class="sidebar-card">
                    <a href="{{ route('dashboard') }}" class="menu-item">
                        <i class="bi bi-house"></i> Home
                    </a>
                    <a href="{{ route('profile.edit') }}" class="menu-item">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-people"></i> Communities
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-book-half"></i> God's Word
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-heart-pulse"></i> Medical Missionary
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-calendar-event"></i> Events
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-briefcase"></i> Mission Opportunities
                    </a>
                    <a href="#" class="menu-item">
                        <i class="bi bi-bookmark"></i> Saved Posts
                    </a>
                </div>

                <section class="sidebar-card group-sidebar" aria-labelledby="your-groups-title">
                    <div class="sidebar-section-heading">
                        <h2 id="your-groups-title">Your fellowships</h2>
                        <button type="button" class="sidebar-icon-button" aria-label="Add group">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>

                    <a href="#" class="group-link">
                        <span class="group-avatar">ST</span>
                        <span class="group-details">
                            <strong>Science &amp; Tech Society</strong>
                            <small>4 new posts</small>
                        </span>
                    </a>
                    <a href="#" class="group-link">
                        <span class="group-avatar group-avatar-lilac">CD</span>
                        <span class="group-details">
                            <strong>Campus Creatives</strong>
                            <small>2 new posts</small>
                        </span>
                    </a>
                    <a href="#" class="sidebar-see-all">See all groups <i class="bi bi-arrow-right"></i></a>
                </section>

                <footer class="sidebar-footer">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                    <a href="#">Help</a>
                    <span>&copy;IUMMC 2026</span>
                </footer>
            </div>

            {{-- CENTER FEED --}}
            <div class="col-lg-6" id="feedContainer">
                <section class="feed-welcome" aria-labelledby="feed-welcome-title">
                    <div class="feed-welcome-copy">
                        <span class="feed-welcome-greeting">Inter-University Medical Missionary Convention</span>
                        <h1 id="feed-welcome-title">
                            Welcome back, {{ explode(' ', trim(auth()->user()->full_name ?? auth()->user()->name))[0] }}
                        </h1>
                        <p>Connect in faith. Grow in medicine. Serve with purpose.</p>
                    </div>
                    <div class="feed-welcome-verse">
                        <strong>“Serve one another”</strong>
                        <span>Galatians 5:13</span>
                    </div>
                </section>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                {{-- Create post --}}
                <x-feed.composer :categories="$categories" />
                <x-feed.create-post-modal :categories="$categories" />

                {{-- Posts --}}
                <h2 class="feed-section-heading">Fellowship feed</h2>
                @forelse ($posts as $post)
                    <x-feed.post-card :post="$post" />
                @empty
                    <div class="sidebar-card text-center text-muted">
                        <p class="mb-1 fw-bold">No posts yet.</p>
                        <p class="small mb-0">Be the first to share something with the IUMMC community!</p>
                    </div>
                @endforelse
            </div>

            {{-- RIGHT SIDEBAR --}}
            <div class="col-lg-3 right-sidebar">

                <section class="sidebar-card upcoming-events" aria-labelledby="upcoming-events-title">
                    <div class="sidebar-section-heading">
                        <h2 id="upcoming-events-title">Upcoming missions</h2>
                        <a href="#" class="sidebar-heading-link">View all</a>
                    </div>

                    <article class="event-list-item">
                        <time class="event-date-tile" datetime="2025-09-19">
                            <strong>19</strong>
                            <span>SEP</span>
                        </time>
                        <div class="event-list-details">
                            <h3>Fall Welcome Social</h3>
                            <p>Student Commons · 5:30 PM</p>
                            <span><i class="bi bi-people"></i> 126 attending</span>
                        </div>
                    </article>

                    <article class="event-list-item">
                        <time class="event-date-tile" datetime="2025-09-23">
                            <strong>23</strong>
                            <span>SEP</span>
                        </time>
                        <div class="event-list-details">
                            <h3>Career Connections Fair</h3>
                            <p>Great Hall · 10:00 AM</p>
                            <span><i class="bi bi-people"></i> 84 attending</span>
                        </div>
                    </article>
                </section>

                             {{-- People you may know --}}
                <section class="bg-white rounded-xl shadow-sm p-4 mb-4">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-bold text-gray-900">STUDENTS TO CONNECT WITH</h2>
                        <a href="#" class="text-xs text-purple-700 hover:underline font-semibold">See all</a>
                    </div>

                    <div id="friendSuggestionsList">
                        <p class="text-xs text-gray-500 text-center py-3">Loading…</p>
                    </div>
                </section>

                <section class="sidebar-card right-sidebar-card" aria-labelledby="suggested-groups-title">
                    <div class="sidebar-section-heading">
                        <h2 id="suggested-groups-title">Groups to join</h2>
                    </div>

                    <div class="suggested-group">
                        <span class="suggested-group-icon"><i class="bi bi-book"></i></span>
                        <span class="suggested-group-info">
                            <strong>Bible Study</strong>
                            <small>2.4K members</small>
                        </span>
                    </div>
                    <div class="suggested-group">
                        <span class="suggested-group-icon"><i class="bi bi-heart-pulse"></i></span>
                        <span class="suggested-group-info">
                            <strong>Medical Missionaries</strong>
                            <small>4.7K members</small>
                        </span>
                    </div>
                    <div class="suggested-group">
                        <span class="suggested-group-icon"><i class="bi bi-mortarboard"></i></span>
                        <span class="suggested-group-info">
                            <strong>University Students</strong>
                            <small>8.2K members</small>
                        </span>
                    </div>
                    <div class="suggested-group">
                        <span class="suggested-group-icon"><i class="bi bi-globe"></i></span>
                        <span class="suggested-group-info">
                            <strong>Global Missionaries</strong>
                            <small>1.8K members</small>
                        </span>
                    </div>
                </section>

                <section class="sidebar-card right-sidebar-card" aria-labelledby="online-students-title">
                    <div class="sidebar-section-heading">
                        <h2 id="online-students-title">People online</h2>
                    </div>

                    @forelse ($onlineUsers as $onlineUser)
                        <div class="online-person">
                            <span class="online-person-avatar">
                                @if ($onlineUser->profile?->profile_photo)
                                    <img src="{{ Storage::disk('public')->url($onlineUser->profile->profile_photo) }}"
                                         alt="{{ $onlineUser->full_name ?? $onlineUser->name }}">
                                @else
                                    {{ strtoupper(substr($onlineUser->full_name ?? $onlineUser->name, 0, 1)) }}
                                @endif
                            </span>
                            <span class="online-person-info">
                                <strong>{{ $onlineUser->full_name ?? $onlineUser->name }}</strong>
                                <small>{{ $onlineUser->activity_status }}</small>
                            </span>
                        </div>
                    @empty
                        <p class="small text-muted mb-0">No one else is online right now.</p>
                    @endforelse
                </section>

                <section class="featured-community" aria-labelledby="featured-community-title">
                    <div class="featured-community-icon"><i class="bi bi-globe-americas"></i></div>
                    <p>Featured fellowship</p>
                    <h2 id="featured-community-title">Campus Medical Missionaries</h2>
                    <p class="featured-community-description">United by faith, equipped to heal, and called to serve.</p>
                    <span class="featured-community-members"><i class="bi bi-people-fill"></i> +2.4k members</span>
                    <button type="button" class="featured-community-button">Join fellowship</button>
                </section>

            </div>
        </div>
    </div>


    {{-- ==========================================================
         POST REPORT MODAL (shared across all posts)
         ========================================================== --}}
    <div id="reportModal" class="hidden fixed inset-0 z-[9999]">
        <div class="absolute inset-0 bg-black/60" onclick="closeReportModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Report post</h2>
                    <button type="button" onclick="closeReportModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form id="reportForm" class="p-5">
                    @csrf
                    <input type="hidden" id="reportPostId" value="">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">Why are you reporting this post?</label>

                    <select id="reportReason"
                            required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">-- Select a reason --</option>
                        <option value="harassment">Harassment</option>
                        <option value="spam">Spam</option>
                        <option value="inappropriate">Inappropriate content</option>
                        <option value="hate">Hate or abuse</option>
                        <option value="fraud">Fraud</option>
                        <option value="malicious_link">Malicious link</option>
                        <option value="medical_misinformation">Medical misinformation ⚠️</option>
                        <option value="threats">Threats</option>
                        <option value="impersonation">Impersonation</option>
                        <option value="other">Other</option>
                    </select>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">Details (optional)</label>
                    <textarea id="reportDetails"
                              rows="3"
                              maxlength="1000"
                              placeholder="Provide additional context..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none mb-4 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>

                    <div id="reportError" class="hidden text-sm text-red-600 mb-3"></div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" onclick="closeReportModal()"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit"
                                id="reportSubmitBtn"
                                class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white text-sm font-bold rounded-lg transition">
                            Submit report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Toast (for feedback) --}}
    <div id="globalToast" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-sm px-5 py-2.5 rounded-full shadow-xl z-[9999]"></div>


<script>
        // ============================================================
        // FRIEND SUGGESTIONS
        // ============================================================
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('friendSuggestionsList');
            if (!container) return;

            @php
                $suggestionsJson = $friendSuggestions->map(fn ($u) => [
                    'id'         => $u->id,
                    'name'       => $u->full_name ?? $u->name,
                    'initial'    => strtoupper(substr($u->full_name ?? $u->name, 0, 1)),
                    'avatar_url' => $u->profile?->profile_photo
                        ? \Storage::disk('public')->url($u->profile->profile_photo)
                        : null,
                    'university' => $u->university?->short_name ?? $u->university?->name ?? null,
                    'profile_url' => route('profile.show', $u),
                ])->toArray();
            @endphp

            const suggestions = @json($suggestionsJson);

            if (suggestions.length === 0) {
                container.innerHTML = '<p class="text-xs text-gray-500 text-center py-3">No suggestions right now.</p>';
                return;
            }

            container.innerHTML = '';

            suggestions.forEach(s => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2 mb-3';
                row.innerHTML = `
                    <a href="${s.profile_url}" class="flex items-center gap-2 flex-1 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                            ${s.avatar_url
                                ? `<img src="${s.avatar_url}" class="w-full h-full object-cover">`
                                : s.initial}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-900 truncate">${s.name}</p>
                            <p class="text-xs text-gray-500 truncate">${s.university || ''}</p>
                        </div>
                    </a>
                    <button type="button"
                            class="flex-shrink-0 w-8 h-8 rounded-full border border-purple-200 text-purple-700 hover:bg-purple-50 flex items-center justify-center transition"
                            onclick="followSuggestion(this, ${s.id})"
                            aria-label="Follow ${s.name}">
                        <i class="bi bi-person-plus"></i>
                    </button>
                `;
                container.appendChild(row);
            });
        });

        function followSuggestion(btn, userId) {
            btn.disabled = true;

            fetch(`/u/${userId}/follow`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.following) {
                    btn.innerHTML = '<i class="bi bi-check2"></i>';
                    btn.classList.remove('border-purple-200', 'text-purple-700');
                    btn.classList.add('border-green-200', 'bg-green-50', 'text-green-700');
                }
            })
            .catch(err => console.error('Follow failed:', err))
            .finally(() => btn.disabled = false);
        }
</script>
</x-app-layout>
