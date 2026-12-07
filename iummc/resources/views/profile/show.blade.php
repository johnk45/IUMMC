
    <x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[72px]">

        {{-- ==========================================================header===}}
                <div class="bg-white shadow-sm">
            <div class="max-w-[1100px] mx-auto">

                {{-- Cover photo --}}
                <div class="relative h-40 sm:h-56 md:h-64 bg-gradient-to-br from-purple-700 via-violet-700 to-purple-900">
                    @if ($user->profile?->cover_photo)
                        <img src="{{ Storage::disk('public')->url($user->profile->cover_photo) }}"
                             alt="{{ $user->full_name ?? $user->name }} cover"
                             class="w-full h-full object-cover">
                    @endif
                </div>

                {{-- Avatar + identity + actions --}}
                <div class="px-4 sm:px-8 pb-6">

                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-14 sm:-mt-20">
                        {{-- Avatar --}}
                        <div class="flex-shrink-0">
                            <div class="w-28 h-28 sm:w-40 sm:h-40 rounded-full ring-4 ring-white bg-gradient-to-br from-purple-600 to-violet-700 text-white flex items-center justify-center text-5xl sm:text-6xl font-bold overflow-hidden shadow-lg">
                                @if ($user->profile?->profile_photo)
                                    <img src="{{ Storage::disk('public')->url($user->profile->profile_photo) }}"
                                         alt="{{ $user->full_name ?? $user->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($user->full_name ?? $user->name ?? '?', 0, 1)) }}
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            @if ($isOwnProfile)
                                <a href="{{ route('profile.edit') }}"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold rounded-lg transition text-sm border border-purple-200">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit Profile
                                </a>
                            @else
                                <button type="button"
                                        id="followBtn"
                                        data-user-id="{{ $user->id }}"
                                        data-following="{{ $isFollowing ? 'true' : 'false' }}"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 font-bold rounded-lg transition text-sm
                                               @if ($isFollowing)
                                                   bg-gray-100 hover:bg-gray-200 text-gray-800
                                               @else
                                                   bg-purple-700 hover:bg-purple-800 text-white shadow-sm
                                               @endif">
                                    <i class="bi {{ $isFollowing ? 'bi-check2' : 'bi-person-plus' }}"></i>
                                    <span class="follow-label">{{ $isFollowing ? 'Following' : 'Follow' }}</span>
                                </button>
                                <button type="button"
                                        id="openPrayerRequest"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg transition text-sm border border-rose-200">
                                    <i class="bi bi-heart-pulse"></i>
                                    Request prayer
                                </button>
                            @endif
                        </div>
                    </div>
                    {{-- Name + meta + stats --}}
                    <div class="mt-4">
                   
                                  <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                            {{ $user->full_name ?? $user->name }}
                        </h1>
                        @if ($user->is_verified)
                            <i class="bi bi-patch-check-fill text-blue-600 text-xl" title="Verified"></i>
                        @endif
                        <span id="friendBadge"
                              class="hidden inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full border border-purple-200">
                            <i class="bi bi-people-fill"></i>
                            Friends
                        </span>
                    </div>

                        <p class="text-sm text-gray-600 mt-1">
                            @if ($user->university)
                                {{ $user->university->name }}
                            @endif
                            @if ($user->university && $user->role)
                                ·
                            @endif
                            @if ($user->role)
                                <span class="capitalize">{{ str_replace('_', ' ', $user->role) }}</span>
                            @endif
                        </p>

                        <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5">
                            <span class="inline-block w-2 h-2 rounded-full {{ $user->isOnline() ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $user->activity_status }}
                        </p>

                        @if ($user->profile?->bio)
                            <p class="text-sm text-gray-700 mt-3 max-w-2xl">{{ $user->profile->bio }}</p>
                        @endif

                        {{-- Stats bar --}}
                        <div class="mt-5 grid grid-cols-4 gap-2 sm:gap-3 max-w-md">
                            <div class="text-center py-2">
                                <p class="text-lg sm:text-xl font-bold text-gray-900">{{ number_format($user->posts_count) }}</p>
                                <p class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide">Posts</p>
                            </div>
                            <div class="text-center py-2">
                                <p class="text-lg sm:text-xl font-bold text-gray-900">{{ number_format($user->friends_count) }}</p>
                                <p class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide">Friends</p>
                            </div>

                      <div class="text-center py-2">
    <p class="text-lg sm:text-xl font-bold text-gray-900" data-stat="followers">{{ number_format($user->followers_count) }}</p>
    <p class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide">Followers</p>
</div>
                            <div class="text-center py-2">
                                <p class="text-lg sm:text-xl font-bold text-gray-900">{{ number_format($user->following_count) }}</p>
                                <p class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide">Following</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==========================================================
             CONTENT — centered at max 800px
             ========================================================== --}}
        <div class="max-w-[800px] mx-auto px-3 sm:px-4 mt-5">

            {{-- Tabs --}}
            <div class="bg-white rounded-xl shadow-sm mb-4 sticky top-[72px] z-10">
                <div class="flex overflow-x-auto">
                    <button type="button" class="profile-tab active" data-tab="posts">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>Posts</span>
                    </button>
                    <button type="button" class="profile-tab" data-tab="about">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>About</span>
                    </button>
                    <button type="button" class="profile-tab" data-tab="photos">
                        <i class="bi bi-image"></i>
                        <span>Photos</span>
                        @if ($photoCount > 0)
                            <span class="text-[11px] text-gray-500 ml-1">{{ $photoCount }}</span>
                        @endif
                    </button>
                    <button type="button" class="profile-tab" data-tab="friends">
                        <i class="bi bi-people"></i>
                        <span>Friends</span>
                    </button>
                </div>
            </div>

            {{-- ==========================================
                 TAB: POSTS
                 ========================================== --}}
            <div id="tab-posts" class="tab-content space-y-4">
                @forelse ($posts as $post)
                    <x-feed.post-card :post="$post" />
                @empty
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="bi bi-inbox text-5xl text-gray-300"></i>
                        <p class="mt-3 text-lg font-semibold text-gray-600">No posts yet</p>
                        <p class="text-sm text-gray-500 mt-1">
                            @if ($isOwnProfile)
                                You haven't posted anything yet. Share something with the community!
                            @else
                                {{ $user->full_name ?? $user->name }} hasn't posted anything yet.
                            @endif
                        </p>
                        @if ($isOwnProfile)
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#6d28d9] hover:bg-[#5521ae] text-white text-sm font-bold rounded-lg transition">
                                <i class="bi bi-plus-lg"></i> Create a post
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- ==========================================
                 TAB: ABOUT
                 ========================================== --}}
            <div id="tab-about" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">About</h2>

                    {{-- Bio --}}
                    @if ($user->profile?->bio)
                        <div class="mb-5 pb-5 border-b border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Bio</p>
                            <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $user->profile->bio }}</p>
                        </div>
                    @endif

                    {{-- Sections grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">

                        @if ($user->university)
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">University</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->university->name }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($user->profile?->course)
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-book-fill"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Course</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $user->profile->course }}
                                        @if ($user->profile->year_of_study)
                                            · Year {{ $user->profile->year_of_study }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if ($user->profile?->location)
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Location</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->profile->location }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($user->profile?->ministry_focus)
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-heart-pulse-fill"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Ministry Focus</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->profile->ministry_focus }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($user->profile?->availability)
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Availability</p>
                                    <p class="text-sm font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $user->profile->availability) }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Languages --}}
                    @if ($user->profile?->languages && count($user->profile->languages))
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Languages</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($user->profile->languages as $lang)
                                    <span class="px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 text-xs font-medium">{{ $lang }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Interests --}}
                    @if ($user->profile?->interests && count($user->profile->interests))
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Interests</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($user->profile->interests as $interest)
                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">{{ $interest }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Certifications --}}
                    @if ($user->profile?->certifications)
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Certifications</p>
                            <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $user->profile->certifications }}</p>
                        </div>
                    @endif

                    {{-- Missionary experience --}}
                    @if ($user->profile?->missionary_experience)
                        <div class="mt-5 pt-5 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Missionary Experience</p>
                            <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $user->profile->missionary_experience }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ==========================================
                 TAB: PHOTOS
                 ========================================== --}}
            <div id="tab-photos" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <div id="photosGrid">
                        <div class="text-center py-10 text-gray-500 text-sm">
                            <i class="bi bi-arrow-repeat inline-block animate-spin"></i> Loading photos…
                        </div>
                    </div>
                </div>
            </div>

                       {{-- ==========================================
                 TAB: FRIENDS
                 ========================================== --}}
            <div id="tab-friends" class="tab-content hidden">
                <section class="friends-module" aria-labelledby="friendsTitle">
                    <div class="friends-module-header">
                        <div class="friends-heading-copy">
                            <span class="friends-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Your community</span>
                            <h2 id="friendsTitle" class="friends-title">Friends</h2>
                            <p class="friends-description">Connect with people in your community.</p>
                        </div>
                        <span id="friendsCountLabel" class="friends-count"><i class="bi bi-people-fill" aria-hidden="true"></i> Loading…</span>
                    </div>

                    @if ($isOwnProfile)
                        <nav class="friends-sections" aria-label="Friends sections">
                            <button type="button" class="friends-section active" data-friends-section="suggestions">
                                Suggestions
                            </button>
                            <button type="button" class="friends-section" data-friends-section="friends">
                                Your friends
                            </button>
                            <button type="button" class="friends-section" data-friends-section="requests">
                                Friend requests <span id="friendRequestCount" class="friends-request-count hidden">0</span>
                            </button>
                        </nav>
                    @endif

                    <label class="friends-search-wrap">
                        <i class="bi bi-search friends-search-icon" aria-hidden="true"></i>
                        <input id="friendsSearch"
                               type="search"
                               class="friends-search"
                               placeholder="{{ $isOwnProfile ? 'Search people...' : 'Search friends...' }}"
                               aria-label="Search {{ $isOwnProfile ? 'people' : 'friends' }}">
                    </label>

                    <div id="friendsList" class="friends-list">
                        <div class="friends-loading">
                            <span class="friends-loading-icon"><i class="bi bi-arrow-repeat animate-spin" aria-hidden="true"></i></span>
                            <span>Loading friends…</span>
                        </div>
                    </div>
                </section>
            </div>

        </div>
    </div>

    @unless ($isOwnProfile)
        <div id="prayerRequestModal"
             class="fixed inset-0 z-[10000] hidden items-center justify-center bg-black/50 p-4"
             role="dialog"
             aria-modal="true"
             aria-labelledby="prayerRequestTitle">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <h2 id="prayerRequestTitle" class="text-lg font-bold text-gray-900">Send a prayer request</h2>
                    <button type="button" id="closePrayerRequest" class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form id="prayerRequestForm" class="p-5">
                    <p class="mb-3 text-sm text-gray-600">
                        Your request will be sent privately to {{ $user->full_name ?? $user->name }} and appear in their notifications.
                    </p>
                    <label for="prayerRequestText" class="mb-1 block text-sm font-semibold text-gray-700">Prayer request</label>
                    <textarea id="prayerRequestText"
                              name="request"
                              rows="5"
                              maxlength="2000"
                              required
                              class="w-full resize-y rounded-xl border border-gray-300 p-3 text-sm focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200"
                              placeholder="Share what you would like prayer for..."></textarea>
                    <p id="prayerRequestError" class="mt-2 hidden text-sm text-red-600" role="alert"></p>
                    <p id="prayerRequestSuccess" class="mt-2 hidden text-sm font-semibold text-green-700" role="status"></p>
                    <button type="submit"
                            id="sendPrayerRequest"
                            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-purple-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-purple-800 disabled:cursor-wait disabled:opacity-60">
                        <i class="bi bi-send"></i>
                        Send request
                    </button>
                </form>
            </div>
        </div>
    @endunless

    {{-- ==========================================================
         STYLES
         ========================================================== --}}
    <style>
        .profile-tab {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.95rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #6b7280;
            background: transparent;
            border: none;
            cursor: pointer;
            position: relative;
            white-space: nowrap;
            transition: color 0.15s, background 0.15s;
        }
        .profile-tab:hover { background: #faf7ff; color: #6d28d9; }
        .profile-tab.active { color: #6d28d9; }
        .profile-tab.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 15%;
            right: 15%;
            height: 3px;
            background: #6d28d9;
            border-radius: 3px 3px 0 0;
        }

        .friends-module {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #ece8f2;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 12px 34px rgba(48, 35, 77, .06);
        }

        .friends-module-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
            padding: 27px 28px 24px;
            border-bottom: 1px solid #f0edf4;
            background:
                radial-gradient(ellipse at 95% 10%, rgba(211, 196, 248, .42), transparent 36%),
                linear-gradient(115deg, #fff 5%, #fbfaff 100%);
        }

        .friends-module-header::after {
            position: absolute;
            top: -77px;
            right: 52px;
            width: 150px;
            height: 150px;
            border: 1px solid rgba(139, 111, 201, .13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .friends-heading-copy {
            position: relative;
            z-index: 1;
        }

        .friends-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 7px;
            color: #7856c1;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .friends-title {
            margin: 0;
            color: #29233a;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.15;
        }

        .friends-description {
            margin: 7px 0 0;
            color: #837d8f;
            font-size: 12px;
            line-height: 1.6;
        }

        .friends-count {
            position: relative;
            z-index: 1;
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid #e9e1f8;
            border-radius: 99px;
            color: #6847ad;
            background: rgba(255, 255, 255, .82);
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .friends-search-wrap {
            position: relative;
            display: block;
            margin: 19px 22px 5px;
        }

        .friends-search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            color: #9892a2;
            font-size: 13px;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .friends-search {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 37px;
            border: 1px solid #eeebf2;
            border-radius: 12px;
            outline: none;
            color: #302a3e;
            background: #faf9fc;
            font-size: 12px;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .friends-search:focus {
            border-color: #b9a5e8;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(121, 85, 213, .1);
        }

        .friends-sections {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 12px 20px 0;
            border-bottom: 1px solid #f0edf4;
        }

        .friends-section {
            position: relative;
            flex: 0 0 auto;
            padding: 10px 12px 12px;
            border: 0;
            border-radius: 8px 8px 0 0;
            color: #65616c;
            background: transparent;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
        }

        .friends-section:hover { background: #f7f5fa; color: #5b21b6; }
        .friends-section.active { color: #5b21b6; }
        .friends-section.active::after {
            position: absolute;
            right: 8px;
            bottom: 0;
            left: 8px;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: #6d28d9;
            content: "";
        }

        .friends-request-count {
            display: inline-flex;
            min-width: 19px;
            height: 19px;
            align-items: center;
            justify-content: center;
            margin-left: 4px;
            padding: 0 5px;
            border-radius: 10px;
            color: #fff;
            background: #6d28d9;
            font-size: 10px;
        }

        .friends-list {
            padding: 13px 16px 20px;
        }

        .friends-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .friend-card {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid #efedf3;
            border-radius: 16px;
            color: inherit;
            background: #fff;
            text-decoration: none;
            transition: border-color .18s ease, background .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .friend-card-main {
            display: flex;
            min-width: 0;
            flex: 1;
            align-items: center;
            gap: 12px;
            color: inherit;
            text-decoration: none;
        }

        .friend-card-actions {
            display: flex;
            flex: 0 0 auto;
            gap: 6px;
        }

        .friend-action {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0 10px;
            border: 0;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .friend-action:disabled { cursor: wait; opacity: .6; }
        .friend-action-primary { color: #fff; background: #6d28d9; }
        .friend-action-primary:hover { background: #5521ae; }
        .friend-action-muted { color: #383342; background: #eeeaf4; }
        .friend-action-muted:hover { background: #e2ddec; }
        .friend-action-danger { color: #514b59; background: #f3f1f5; }
        .friend-action-danger:hover { color: #a11b31; background: #fce9ed; }

        .friend-online {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 4px;
            border-radius: 50%;
            background: #22a06b;
        }

        .friend-card:hover {
            transform: translateY(-2px);
            border-color: #ded3f3;
            background: #fcfaff;
            box-shadow: 0 9px 20px rgba(55, 39, 88, .07);
        }

        .friend-avatar {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            overflow: hidden;
            border: 2px solid #fff;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(145deg, #b59aeb, #7754c1);
            box-shadow: 0 3px 10px rgba(88, 63, 146, .17);
            font-size: 16px;
            font-weight: 800;
        }

        .friend-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .friend-card-copy {
            min-width: 0;
            flex: 1;
        }

        .friend-name {
            display: block;
            overflow: hidden;
            color: #322c40;
            font-size: 12px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .friend-university {
            display: block;
            overflow: hidden;
            margin-top: 4px;
            color: #8b8596;
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .friend-card-arrow {
            display: grid;
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            place-items: center;
            border-radius: 9px;
            color: #8a6ac7;
            background: #f5f1fc;
            font-size: 12px;
            transition: color .18s ease, background .18s ease;
        }

        .friend-card:hover .friend-card-arrow {
            color: #fff;
            background: #7955c6;
        }

        .friends-empty {
            padding: 44px 20px 48px;
            color: #837d8f;
            text-align: center;
        }

        .friends-empty-icon,
        .friends-loading-icon {
            display: grid;
            width: 58px;
            height: 58px;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 19px;
            color: #7955c6;
            background: #f3effb;
            font-size: 23px;
        }

        .friends-empty-title {
            margin: 0 0 6px;
            color: #383147;
            font-size: 14px;
            font-weight: 800;
        }

        .friends-empty-copy {
            max-width: 280px;
            margin: 0 auto;
            font-size: 11px;
            line-height: 1.7;
        }

        .friends-loading {
            padding: 34px 20px;
            color: #898394;
            font-size: 12px;
            text-align: center;
        }

        .friends-loading-icon {
            width: 46px;
            height: 46px;
            margin-bottom: 11px;
            border-radius: 15px;
            font-size: 17px;
        }

        .friends-no-results {
            display: none;
            padding: 24px 12px;
            color: #898394;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 640px) {
            .profile-tab { font-size: 0.82rem; padding: 0.75rem 0.5rem; gap: 0; }
            .profile-tab span { display: none; }
            .profile-tab i { font-size: 1.15rem; }

            .friends-module-header { padding: 22px 18px 19px; }
            .friends-title { font-size: 22px; }
            .friends-description { max-width: 220px; }
            .friends-count { gap: 5px; padding: 8px 9px; font-size: 10px; }
            .friends-search-wrap { margin-right: 14px; margin-left: 14px; }
            .friends-list { padding: 10px 12px 15px; }
            .friends-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            .friend-card { padding: 11px; }
            .friends-sections { gap: 2px; padding-right: 10px; padding-left: 10px; }
            .friends-section { padding-right: 9px; padding-left: 9px; font-size: 12px; }
            .friend-card-actions { flex-direction: column; }
            .friend-action { min-height: 30px; padding: 0 8px; }
        }

        @media (max-width: 380px) {
            .friends-module-header { align-items: flex-start; gap: 9px; }
            .friends-count { margin-top: 4px; }
            .friends-description { max-width: 170px; }
        }
    </style>

    {{-- ==========================================================
         JS — tabs, follow, photos loader
         ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ---- Tab switching ----
            const tabs = document.querySelectorAll('.profile-tab');
            const contents = document.querySelectorAll('.tab-content');
            const prayerModal = document.getElementById('prayerRequestModal');
            const prayerForm = document.getElementById('prayerRequestForm');

            function closePrayerModal() {
                prayerModal?.classList.add('hidden');
                prayerModal?.classList.remove('flex');
            }

            document.getElementById('openPrayerRequest')?.addEventListener('click', () => {
                prayerModal?.classList.remove('hidden');
                prayerModal?.classList.add('flex');
                document.getElementById('prayerRequestText')?.focus();
            });
            document.getElementById('closePrayerRequest')?.addEventListener('click', closePrayerModal);
            prayerModal?.addEventListener('click', event => {
                if (event.target === prayerModal) closePrayerModal();
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') closePrayerModal();
            });

            prayerForm?.addEventListener('submit', async event => {
                event.preventDefault();
                const submit = document.getElementById('sendPrayerRequest');
                const error = document.getElementById('prayerRequestError');
                const success = document.getElementById('prayerRequestSuccess');
                error.classList.add('hidden');
                success.classList.add('hidden');
                submit.disabled = true;

                try {
                     @if (Route::has('prayer-requests.store'))
                        const response = await fetch(@json(route('prayer-requests.store', $user)), {
                    @else
                        const response = await Promise.reject(new Error('Prayer requests not available yet'));
                        if (false) { // dead code so brackets stay balanced
                    @endif {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            request: document.getElementById('prayerRequestText').value,
                        }),
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        const validationMessage = result.errors?.request?.[0];
                        throw new Error(validationMessage || result.error || 'Could not send your prayer request. Please try again.');
                    }

                    prayerForm.reset();
                    success.textContent = 'Your prayer request was sent privately.';
                    success.classList.remove('hidden');
                } catch (requestError) {
                    error.textContent = requestError.message || 'Could not send your prayer request. Please try again.';
                    error.classList.remove('hidden');
                } finally {
                    submit.disabled = false;
                }
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    const target = tab.dataset.tab;
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    contents.forEach(c => c.classList.add('hidden'));
                    const panel = document.getElementById('tab-' + target);
                    if (panel) panel.classList.remove('hidden');
                    if (target === 'photos') loadPhotos();
                    if (target === 'friends') loadFriends();
                });
            });
            const requestedTab = new URLSearchParams(window.location.search).get('tab');
            tabs.forEach(tab => {
                if (tab.dataset.tab === requestedTab) tab.click();
            });

            // ---- Follow button ----
            const followBtn = document.getElementById('followBtn');
            if (followBtn) {
                followBtn.addEventListener('click', function () {
                    const userId = followBtn.dataset.userId;
                    followBtn.disabled = true;

                    fetch(`/u/${userId}/follow`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({}),
                    })
                    .then(r => r.json())
                    .then(data => {
                        followBtn.dataset.following = data.following ? 'true' : 'false';
                        const label = followBtn.querySelector('.follow-label');
                        const icon = followBtn.querySelector('i');

                        if (data.following) {
                            followBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 font-bold rounded-lg transition text-sm bg-gray-100 hover:bg-gray-200 text-gray-800';
                            label.textContent = 'Following';
                            icon.className = 'bi bi-check2';
                        } else {
                            followBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 font-bold rounded-lg transition text-sm bg-[#6d28d9] hover:bg-[#5521ae] text-white';
                            label.textContent = 'Follow';
                            icon.className = 'bi bi-person-plus';
                        }

                        // Update follower count display (if visible)
                        const followersEl = document.querySelector('[data-stat="followers"]');
                        if (followersEl && data.followers_count !== undefined) {
                            followersEl.textContent = data.followers_count.toLocaleString();
                        }
                    })
                    .catch(err => console.error('Follow failed:', err))
                    .finally(() => followBtn.disabled = false);
                });
            }

            // ---- Photos loader ----
            let photosLoaded = false;
            function loadPhotos() {
                if (photosLoaded) return;
                photosLoaded = true;

                const grid = document.getElementById('photosGrid');

                fetch(`/u/{{ $user->id }}/photos`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.photos || data.photos.length === 0) {
                        grid.innerHTML = '<p class="text-center py-10 text-gray-500 text-sm">No photos yet.</p>';
                        return;
                    }

                    grid.innerHTML = '<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2"></div>';
                    const wrap = grid.querySelector('.grid');

                    data.photos.forEach(url => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'aspect-square rounded-lg overflow-hidden bg-gray-100 hover:opacity-90 transition';
                        btn.innerHTML = `<img src="${url}" alt="Photo" class="w-full h-full object-cover" loading="lazy">`;
                        btn.addEventListener('click', () => window.openImageViewer(url));
                        wrap.appendChild(btn);
                    });
                })
                .catch(err => {
                    console.error('Failed to load photos:', err);
                    grid.innerHTML = '<p class="text-center py-10 text-red-500 text-sm">Could not load photos.</p>';
                });
            }
        });


            // ============================================================
            // FRIEND BADGE + FRIENDS LIST
            // ============================================================
            const userId = {{ $user->id }};
            const viewerId = {{ auth()->id() }};
            const friendBadge = document.getElementById('friendBadge');

            // ---- Friend badge (only for other users) ----
            if (userId !== viewerId) {
                fetch(`/u/${userId}/friend-status`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.is_friend && friendBadge) {
                        friendBadge.classList.remove('hidden');
                    }
                })
                .catch(err => console.error('Friend status check failed:', err));
            }

            // ---- Friends list and friend management ----
            let friendsLoaded = false;
            let friendHub = null;
            let friendsSection = 'suggestions';
            const isOwnFriendsPage = userId === viewerId;
            const friendsContainer = document.getElementById('friendsList');
            const friendsCountLabel = document.getElementById('friendsCountLabel');
            const friendsSearch = document.getElementById('friendsSearch');
            let legacyFriends = [];

            document.querySelectorAll('[data-friends-section]').forEach(button => {
                button.addEventListener('click', () => {
                    friendsSection = button.dataset.friendsSection;
                    document.querySelectorAll('[data-friends-section]').forEach(item => {
                        item.classList.toggle('active', item === button);
                    });
                    renderFriendHub();
                });
            });

            friendsSearch?.addEventListener('input', () => {
                if (isOwnFriendsPage) {
                    renderFriendHub();
                } else if (friendsLoaded) {
                    renderFriendCards(legacyFriends, 'friends', 'No friends match your search.');
                }
            });

            function loadFriends() {
                if (friendsLoaded) return;
                friendsLoaded = true;
                const endpoint = isOwnFriendsPage ? '/friends/hub' : `/u/${userId}/friends`;

                fetch(endpoint, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    }
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.error || 'Could not load friends.');
                    return data;
                })
                .then(data => {
                    if (isOwnFriendsPage) {
                        friendHub = data;
                        const requestCount = document.getElementById('friendRequestCount');
                        if (requestCount) {
                            requestCount.textContent = String(data.requests.length);
                            requestCount.classList.toggle('hidden', data.requests.length === 0);
                        }
                        renderFriendHub();
                        return;
                    }

                    legacyFriends = data.friends || [];
                    friendsCountLabel.innerHTML = `<i class="bi bi-people-fill" aria-hidden="true"></i> ${data.count} ${data.count === 1 ? 'friend' : 'friends'}`;
                    renderFriendCards(legacyFriends, 'friends', 'No friends match your search.');
                })
                .catch(error => {
                    console.error('Failed to load friends:', error);
                    friendsContainer.textContent = error.message || 'Could not load friends.';
                    friendsContainer.classList.add('text-center', 'py-8', 'text-red-500', 'text-sm');
                });
            }

            function renderFriendHub() {
                if (!friendHub) return;
                const sectionDetails = {
                    suggestions: {
                        title: 'Suggestions',
                        icon: 'bi-person-plus',
                        empty: 'No suggestions right now. Check back later to discover people in your community.',
                    },
                    friends: {
                        title: 'Your friends',
                        icon: 'bi-people',
                        empty: 'Your friends will appear here when you connect with someone.',
                    },
                    requests: {
                        title: 'Friend requests',
                        icon: 'bi-person-check',
                        empty: 'You have no new friend requests.',
                    },
                };
                const people = friendHub[friendsSection] || [];
                const details = sectionDetails[friendsSection];
                friendsCountLabel.innerHTML = `<i class="bi ${details.icon}" aria-hidden="true"></i> ${people.length} ${people.length === 1 ? 'person' : 'people'}`;
                renderFriendCards(people, friendsSection, details.empty);
            }

            function renderFriendCards(people, section, emptyMessage) {
                const term = friendsSearch.value.trim().toLowerCase();
                const matches = people.filter(person =>
                    `${person.name || ''} ${person.university || ''}`.toLowerCase().includes(term)
                );

                if (matches.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'friends-empty';
                    const icon = document.createElement('span');
                    icon.className = 'friends-empty-icon';
                    icon.innerHTML = `<i class="bi ${term ? 'bi-search' : 'bi-people'}" aria-hidden="true"></i>`;
                    const copy = document.createElement('p');
                    copy.className = 'friends-empty-copy';
                    copy.textContent = term ? 'No people match your search.' : emptyMessage;
                    empty.append(icon, copy);
                    friendsContainer.replaceChildren(empty);
                    return;
                }

                const grid = document.createElement('div');
                grid.className = 'friends-grid';
                matches.forEach(person => grid.appendChild(createFriendCard(person, section)));
                friendsContainer.replaceChildren(grid);
            }

            function createFriendCard(person, section) {
                const card = document.createElement('article');
                card.className = 'friend-card';

                const link = document.createElement('a');
                link.href = person.profile_url;
                link.className = 'friend-card-main';
                const avatar = document.createElement('span');
                avatar.className = 'friend-avatar';
                if (person.avatar_url) {
                    const image = document.createElement('img');
                    image.src = person.avatar_url;
                    image.alt = '';
                    image.loading = 'lazy';
                    avatar.appendChild(image);
                } else {
                    avatar.textContent = person.initial || '?';
                }

                const copy = document.createElement('span');
                copy.className = 'friend-card-copy';
                const name = document.createElement('span');
                name.className = 'friend-name';
                name.textContent = person.name || 'IUMMC member';
                const university = document.createElement('span');
                university.className = 'friend-university';
                university.textContent = person.is_online
                    ? `Active now${person.university ? ` · ${person.university}` : ''}`
                    : person.university || 'IUMMC community';
                if (person.is_online) {
                    const online = document.createElement('span');
                    online.className = 'friend-online';
                    online.setAttribute('aria-label', 'Active now');
                    university.prepend(online);
                }
                copy.append(name, university);
                link.append(avatar, copy);
                card.appendChild(link);

                if (section === 'suggestions' || section === 'requests') {
                    const actions = document.createElement('div');
                    actions.className = 'friend-card-actions';
                    if (section === 'suggestions') {
                        actions.appendChild(createFriendAction('Add friend', 'bi-person-plus', 'primary', async button => {
                            await sendFriendRequest(person.id, button);
                        }));
                    } else {
                        actions.append(
                            createFriendAction('Confirm', 'bi-check2', 'primary', async button => {
                                await sendFriendRequest(person.id, button);
                            }),
                            createFriendAction('Delete', 'bi-x-lg', 'danger', async button => {
                                await updateFriendRequest(person.id, 'DELETE', button);
                            })
                        );
                    }
                    card.appendChild(actions);
                } else {
                    const arrow = document.createElement('span');
                    arrow.className = 'friend-card-arrow';
                    arrow.innerHTML = '<i class="bi bi-arrow-up-right" aria-hidden="true"></i>';
                    link.appendChild(arrow);
                }

                return card;
            }

            function createFriendAction(label, iconName, variant, onClick) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = `friend-action friend-action-${variant}`;
                button.innerHTML = `<i class="bi ${iconName}" aria-hidden="true"></i> ${label}`;
                button.addEventListener('click', () => onClick(button));
                return button;
            }

            async function sendFriendRequest(personId, button) {
                await updateFriendRequest(personId, 'POST', button);
            }

            async function updateFriendRequest(personId, method, button) {
                button.disabled = true;
                try {
                    const path = method === 'DELETE'
                        ? `/u/${personId}/follow-request`
                        : `/u/${personId}/follow`;
                    const response = await fetch(path, {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.error || 'Could not update friend request.');
                    friendsLoaded = false;
                    loadFriends();
                } catch (error) {
                    console.error('Friend request update failed:', error);
                    button.disabled = false;
                    const message = document.createElement('p');
                    message.className = 'friends-no-results';
                    message.style.display = 'block';
                    message.textContent = error.message || 'Could not update friend request.';
                    friendsContainer.prepend(message);
                }
            }
    </script>
</x-app-layout>