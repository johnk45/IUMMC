<x-app-layout>
    @php
        $eventPhotos = [
            'https://images.unsplash.com/photo-1680759291470-9c10abc59668?auto=format&fit=crop&w=1000&q=85',
            'https://images.unsplash.com/photo-1621353880594-70b5fd44ecb3?auto=format&fit=crop&w=1000&q=85',
            'https://images.unsplash.com/photo-1652148439208-3e73641d0725?auto=format&fit=crop&w=1000&q=85',
            'https://images.unsplash.com/photo-1743793174491-bcbdf1882ad5?auto=format&fit=crop&w=1000&q=85',
        ];
    @endphp

    <style>
        .mission-events {
            --mission-purple: #6d28d9;
            --mission-purple-dark: #5b21b6;
            --mission-text: #17141f;
            --mission-muted: #706b7b;
            --mission-border: #e9e6ee;
            min-height: calc(100vh - 98px);
            padding: 0 0 48px;
            color: var(--mission-text);
            background: transparent;
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .mission-events-shell {
            display: grid;
            width: min(100%, 1424px);
            grid-template-columns: 250px minmax(0, 680px) 320px;
            align-items: start;
            justify-content: space-between;
            gap: clamp(20px, 3.2vw, 46px);
            margin: 26px auto 0;
            padding: 0 32px;
        }

        .mission-events-inner {
            width: 100%;
            margin: 0 auto;
        }

        .mission-sidebar {
            position: sticky;
            top: 96px;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .mission-left-sidebar {
            grid-column: 1;
            padding-top: 0;
        }

        .mission-right-sidebar {
            grid-column: 3;
            width: 100%;
            max-width: 320px;
            justify-self: end;
            gap: 17px;
        }

        .mission-events-shell > main {
            grid-column: 2;
            min-width: 0;
        }

        .mission-side-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .mission-side-link {
            display: flex;
            min-height: 46px;
            align-items: center;
            gap: 13px;
            padding: 0 12px;
            border-radius: 11px;
            color: var(--mission-text);
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }

        .mission-side-link i {
            width: 17px;
            color: var(--mission-text);
            font-size: 16px;
            text-align: center;
        }

        .mission-side-link:hover {
            background: #f5f3ff;
            color: var(--mission-purple);
        }

        .mission-side-link:hover i { color: var(--mission-purple); }

        .mission-side-link.active {
            background: #ede9fe;
            color: var(--mission-purple-dark);
            font-weight: 700;
        }

        .mission-side-link.active i { color: var(--mission-purple); }

        .mission-side-link em {
            display: inline-flex;
            min-width: 19px;
            height: 19px;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            border-radius: 999px;
            background: var(--mission-purple);
            color: #fff;
            font-size: 11px;
            font-style: normal;
            font-weight: 700;
        }

        .mission-sidebar-groups {
            padding-top: 22px;
            border-top: 1px solid var(--mission-border);
        }

        .mission-sidebar-heading,
        .mission-right-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .mission-sidebar-heading {
            margin: 0 0 11px;
            color: #5b5663;
            font-size: 13px;
            font-weight: 700;
        }

        .mission-sidebar-heading button,
        .mission-right-heading a {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--mission-purple);
            cursor: pointer;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .mission-fellowship {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 8px;
            color: inherit;
            text-decoration: none;
        }

        .mission-fellowship:hover strong { color: var(--mission-purple); }

        .mission-fellowship-avatar {
            display: inline-flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--mission-purple);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .mission-fellowship-avatar.alt { background: #8b5cf6; }

        .mission-fellowship span:last-child,
        .mission-person-info {
            display: flex;
            min-width: 0;
            flex-direction: column;
        }

        .mission-fellowship strong,
        .mission-person-info strong {
            overflow: hidden;
            color: var(--mission-text);
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mission-fellowship small,
        .mission-person-info small {
            margin-top: 3px;
            color: var(--mission-muted);
            font-size: 10px;
        }

        .mission-see-all {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
            color: var(--mission-purple);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .mission-sidebar-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 5px 10px;
            padding: 0 2px;
            margin-top: 30px;
            color: #98939f;
            font-size: 10px;
        }

        .mission-right-card,
        .mission-featured-card {
            overflow: hidden;
            border: 1px solid var(--mission-border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(31, 23, 45, .035);
        }

        .mission-right-card { padding: 17px; }

        .mission-right-heading {
            margin-bottom: 8px;
            color: #5b5663;
            font-size: 13px;
            font-weight: 700;
        }

        .mission-right-heading a {
            font-size: 10px;
            letter-spacing: 0;
            text-transform: none;
            white-space: nowrap;
        }

        .mission-upcoming-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-top: 1px solid #f0edf3;
        }

        .mission-upcoming-item:first-of-type {
            padding-top: 0;
            border-top: 0;
        }

        .mission-upcoming-date {
            display: flex;
            width: 43px;
            height: 49px;
            flex: 0 0 43px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #f5f3ff;
            color: var(--mission-purple);
        }

        .mission-upcoming-date strong { font-size: 18px; line-height: 1; }
        .mission-upcoming-date span { margin-top: 3px; font-size: 8px; font-weight: 800; }

        .mission-upcoming-details { min-width: 0; }

        .mission-upcoming-details strong {
            display: block;
            overflow: hidden;
            color: var(--mission-text);
            font-size: 13px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mission-upcoming-details p {
            margin: 3px 0;
            color: var(--mission-muted);
            font-size: 11px;
        }

        .mission-upcoming-details small {
            color: var(--mission-purple);
            font-size: 9px;
            font-weight: 700;
        }

        .mission-person {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .mission-person { gap: 10px; padding: 10px 0; }
        .mission-person + .mission-person { margin-top: 0; }

        .mission-person-photo {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            overflow: hidden;
            border-radius: 50%;
            background: #f1eaff;
        }

        .mission-person-photo img { width: 100%; height: 100%; object-fit: cover; }
        .mission-person-info { flex: 1; }

        .mission-person-name {
            overflow: hidden;
            color: inherit;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
        }

        .mission-person-name:hover { color: var(--mission-purple); }

        .mission-person-initials {
            display: inline-flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            color: var(--mission-purple);
            font-size: 13px;
            font-weight: 700;
        }

        .mission-person-add {
            display: inline-flex;
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            background: #f5f3ff;
            color: var(--mission-purple);
            font-size: 13px;
        }

        .mission-person-add:hover,
        .mission-person-add.is-following {
            background: var(--mission-purple);
            color: #fff;
        }

        .mission-follow-error {
            margin: -4px 0 10px;
            color: #b42318;
            font-size: 11px;
        }

        .mission-follow-error[hidden] { display: none; }

        .mission-featured-card {
            position: relative;
            padding: 22px;
            border-color: #5b21b6;
            border-radius: 16px;
            background: #5b21b6;
            color: #fff;
            box-shadow: 0 12px 28px rgba(91, 33, 182, .2);
        }

        .mission-featured-card::after {
            position: absolute;
            top: -50px;
            right: -40px;
            width: 155px;
            height: 155px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            box-shadow: 0 0 0 19px rgba(255, 255, 255, .035), 0 0 0 40px rgba(255, 255, 255, .025);
            content: "";
            pointer-events: none;
        }

        .mission-featured-icon {
            display: inline-flex;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            border-radius: 11px;
            background: rgba(255, 255, 255, .14);
            font-size: 17px;
        }

        .mission-featured-card > p {
            margin: 0 0 5px;
            color: #ddd2ff;
            font-size: 11px;
            font-weight: 800;
        }

        .mission-featured-card h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: 18px;
            font-weight: 400;
        }

        .mission-featured-card > p.mission-featured-description {
            margin: 7px 0 17px;
            color: #ddd2ef;
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0;
            line-height: 1.5;
            text-transform: none;
        }

        .mission-featured-members {
            display: flex;
            align-items: center;
            margin-bottom: 13px;
            color: #ddd2ef;
            font-size: 9px;
            font-weight: 600;
        }

        .mission-featured-members img {
            width: 24px;
            height: 24px;
            margin-right: -6px;
            border: 2px solid #5b21b6;
            border-radius: 50%;
            object-fit: cover;
        }

        .mission-featured-members span { margin-left: 12px; }

        .mission-featured-action {
            width: 100%;
            min-height: 38px;
            border: 0;
            border-radius: 9px;
            background: #fff;
            color: var(--mission-purple-dark);
            cursor: pointer;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
        }

        .mission-events-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 156px;
            padding: 27px 29px;
            border: 1px solid #e4dcf5;
            border-radius: 18px;
            background: linear-gradient(125deg, #fff 0%, #f4efff 100%);
        }

        .mission-events-eyebrow {
            margin: 0 0 6px;
            color: var(--mission-purple-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1em;
        }

        .mission-events-hero h1 {
            margin: 0;
            color: var(--mission-text);
            font-size: 34px;
            font-weight: 400;
            letter-spacing: -.035em;
            line-height: 1.15;
        }

        .mission-events-subtitle {
            max-width: 460px;
            margin: 9px 0 0;
            color: var(--mission-muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .mission-events-mark {
            display: grid;
            width: 58px;
            height: 58px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 17px;
            background: var(--mission-purple);
            color: #fff;
            box-shadow: 0 10px 25px rgba(109, 40, 217, .22);
        }

        .mission-events-create {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            border-radius: 12px;
            background: var(--mission-purple);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .mission-events-create:hover,
        .mission-event-action:hover {
            background: var(--mission-purple-dark);
            color: #fff;
        }

        .mission-events-toolbar {
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-top: 17px;
            padding: 15px;
            border: 1px solid var(--mission-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(31, 23, 45, .035);
        }

        .mission-events-search {
            display: flex;
            min-height: 43px;
            align-items: center;
            gap: 9px;
            padding: 0 13px;
            border: 1px solid var(--mission-border);
            border-radius: 11px;
            background: #faf9fb;
            color: var(--mission-muted);
        }

        .mission-events-search input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--mission-text);
            font: inherit;
            font-size: 12px;
        }

        .mission-events-search input::placeholder { color: var(--mission-muted); }

        .mission-event-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .mission-event-filter {
            min-height: 31px;
            padding: 0 12px;
            border: 1px solid var(--mission-border);
            border-radius: 16px;
            background: #fff;
            color: var(--mission-muted);
            cursor: pointer;
            font: inherit;
            font-size: 10px;
            font-weight: 700;
            transition: background .15s, color .15s;
        }

        .mission-event-filter:hover { background: #f3f1f6; color: var(--mission-purple-dark); }

        .mission-event-filter.active {
            border-color: var(--mission-purple);
            background: var(--mission-purple);
            color: #fff;
        }

        .mission-events-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 3px 11px;
        }

        .mission-events-heading strong {
            font-size: 14px;
            font-weight: 700;
        }

        .mission-events-count {
            margin-left: 9px;
            color: var(--mission-muted);
            font-size: 10px;
        }

        .mission-events-past {
            color: var(--mission-purple);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .mission-events-past:hover { text-decoration: underline; }

        .mission-events-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .mission-event-card {
            display: grid;
            min-height: 245px;
            grid-template-columns: 190px minmax(0, 1fr);
            overflow: hidden;
            border: 1px solid var(--mission-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(31, 23, 45, .035);
        }

        .mission-event-photo {
            position: relative;
            min-height: 245px;
            overflow: hidden;
            background: #eeebf1;
        }

        .mission-event-photo img {
            width: 100%;
            height: 100%;
            position: absolute;
            inset: 0;
            object-fit: cover;
        }

        .mission-event-date {
            position: absolute;
            top: 13px;
            left: 13px;
            display: flex;
            width: 48px;
            height: 53px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .94);
            color: var(--mission-purple-dark);
            box-shadow: 0 5px 16px rgba(22, 14, 35, .13);
        }

        .mission-event-date strong {
            font-size: 19px;
            font-weight: 700;
            line-height: 1;
        }

        .mission-event-date span {
            margin-top: 4px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .12em;
        }

        .mission-event-category {
            position: absolute;
            bottom: 13px;
            left: 13px;
            padding: 5px 8px;
            border-radius: 6px;
            background: rgba(41, 26, 64, .78);
            color: #fff;
            font-size: 8px;
            font-weight: 700;
        }

        .mission-event-body {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 20px;
        }

        .mission-event-body h2 {
            margin: 0 0 11px;
            color: var(--mission-text);
            font-size: 17px;
            font-weight: 400;
            line-height: 1.3;
        }

        .mission-event-detail {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 3px 0;
            color: var(--mission-muted);
            font-size: 10px;
        }

        .mission-event-detail i {
            width: 16px;
            color: var(--mission-purple);
            font-size: 16px;
            line-height: 1;
        }

        .mission-event-description {
            margin: 11px 0 16px;
            color: #5f5967;
            font-size: 11px;
            line-height: 1.65;
        }

        .mission-event-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 20px 0 0;
            padding-top: 13px;
        }

        .mission-event-attendance {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--mission-purple-dark);
            font-size: 9px;
            font-weight: 700;
        }

        .mission-event-attendance i { font-size: 16px; }

        .mission-event-action {
            display: inline-flex;
            min-width: 0;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border-radius: 8px;
            background: var(--mission-purple);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
            transition: background .15s;
        }

        .mission-events-empty {
            padding: 38px 20px;
            border: 1px solid var(--mission-border);
            border-radius: 16px;
            background: #fff;
            color: var(--mission-muted);
            text-align: center;
        }

        .mission-events-empty[hidden],
        .mission-event-card[hidden] { display: none; }

        @media (max-width: 1199px) and (min-width: 992px) {
            .mission-events-shell {
                grid-template-columns: 200px minmax(0, 1fr) 250px;
                gap: 16px;
                padding: 0 16px;
            }

            .mission-right-sidebar { max-width: 250px; }
        }

        @media (max-width: 991px) {
            .mission-events-shell {
                display: block;
                width: 100%;
                margin-top: 16px;
                padding: 0 12px;
            }

            .mission-events-shell > main { width: 100%; }
            .mission-sidebar { display: none; }
            .mission-events { min-height: calc(100vh - 102px); }
            .mission-events-inner { max-width: 680px; }
        }

        @media (max-width: 640px) {
            .mission-events {
                padding: 0 0 30px;
            }

            .mission-events-hero {
                min-height: 0;
                gap: 12px;
                padding: 20px 18px;
                border-radius: 15px;
            }

            .mission-events-hero h1 { font-size: 28px; }
            .mission-events-subtitle { font-size: 13px; }
            .mission-events-mark { width: 45px; height: 45px; border-radius: 13px; }
            .mission-events-mark svg { width: 23px; height: 23px; }

            .mission-event-card {
                grid-template-columns: minmax(0, 1fr);
                border-radius: 15px;
            }

            .mission-event-photo { min-height: 215px; }
            .mission-event-body { padding: 19px 18px; }
            .mission-event-body h2 { font-size: 20px; }
            .mission-event-description { margin-top: 12px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mission-event-filter,
            .mission-event-action { transition: none; }
        }
    </style>

    <div class="mission-events-shell">
        <aside class="mission-sidebar mission-left-sidebar" aria-label="Main navigation">
            <nav class="mission-side-nav">
                <a class="mission-side-link" href="{{ route('dashboard') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a>
                <a class="mission-side-link" href="{{ route('profile.show', auth()->user()) }}?tab=friends"><i class="bi bi-people" aria-hidden="true"></i> My Fellowship <em>12</em></a>
                <a class="mission-side-link active" href="{{ route('events.index') }}" aria-current="page"><i class="bi bi-calendar-event" aria-hidden="true"></i> Mission Events</a>
                <a class="mission-side-link" href="{{ route('dashboard') }}#prayer-groups"><i class="bi bi-chat-square-text" aria-hidden="true"></i> Prayer Groups</a>
                <a class="mission-side-link" href="{{ route('dashboard') }}#serve"><i class="bi bi-briefcase" aria-hidden="true"></i> Serve</a>
                <a class="mission-side-link" href="{{ route('dashboard') }}#resources"><i class="bi bi-book" aria-hidden="true"></i> Resources</a>
            </nav>

            <section class="mission-sidebar-groups" aria-labelledby="mission-fellowships-title">
                <h2 class="mission-sidebar-heading" id="mission-fellowships-title">
                    <span>Your fellowships</span>
                    <button type="button" aria-label="Add fellowship"><i class="bi bi-plus-lg" aria-hidden="true"></i></button>
                </h2>
                <a class="mission-fellowship" href="{{ route('profile.show', auth()->user()) }}?tab=friends">
                    <span class="mission-fellowship-avatar">MH</span>
                    <span><strong>Medical Hope Fellowship</strong><small>4 new posts</small></span>
                </a>
                <a class="mission-fellowship" href="{{ route('profile.show', auth()->user()) }}?tab=friends">
                    <span class="mission-fellowship-avatar alt">PW</span>
                    <span><strong>Prayer &amp; The Word</strong><small>2 new posts</small></span>
                </a>
                <a class="mission-see-all" href="{{ route('profile.show', auth()->user()) }}?tab=friends">See all fellowships <i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            </section>

            <footer class="mission-sidebar-footer">
                <span>Privacy</span><span>Terms</span><span>Help</span><span>© IUMMC 2025</span>
            </footer>
        </aside>

        <main class="mission-events" aria-labelledby="mission-events-title">
        <div class="mission-events-inner">
            <section class="mission-events-hero">
                <div>
                    <p class="mission-events-eyebrow">Faith in action</p>
                    <h1 id="mission-events-title">Mission events</h1>
                    <p class="mission-events-subtitle">
                        Gather, grow, and serve with medical missionary students across our campus community.
                    </p>
                </div>
                @if ((auth()->user()?->role === 'super_admin' || auth()->user()?->role === 'content_manager' || auth()->user()?->role === 'university_admin') && Route::has('admin.events.create'))
                    <a class="mission-events-create" href="{{ route('admin.events.create') }}">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        <span>Create event</span>
                    </a>
                @else
                    <div class="mission-events-mark" aria-hidden="true">
                        <i class="bi bi-calendar-plus" style="font-size: 25px"></i>
                    </div>
                @endif
            </section>

            <section class="mission-events-toolbar" aria-label="Find an event">
                <label class="mission-events-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="mission-event-search" placeholder="Search missions, locations, or topics" aria-label="Search events">
                </label>
                <div class="mission-event-filters" aria-label="Event categories">
                    <button class="mission-event-filter active" type="button" data-filter="all" aria-pressed="true">All events</button>
                    <button class="mission-event-filter" type="button" data-filter="medical missions" aria-pressed="false">Medical missions</button>
                    <button class="mission-event-filter" type="button" data-filter="worship" aria-pressed="false">Worship</button>
                    <button class="mission-event-filter" type="button" data-filter="training" aria-pressed="false">Training</button>
                </div>
            </section>

            <div class="mission-events-heading">
                <div>
                    <strong>{{ $tab === 'past' ? 'Past opportunities' : 'Upcoming opportunities' }}</strong>
                    <span class="mission-events-count" id="mission-events-count">{{ $events->count() }} events</span>
                </div>
                @if ($tab === 'past')
                    <a class="mission-events-past" href="{{ route('events.index', ['tab' => 'upcoming']) }}">Upcoming events</a>
                @else
                    <a class="mission-events-past" href="{{ route('events.index', ['tab' => 'past']) }}">Past events</a>
                @endif
            </div>

            @if ($events->isNotEmpty())
                <section class="mission-events-list" aria-live="polite">
                    @foreach ($events as $event)
                        @php
                            $category = strtolower($event->category ?? 'other');
                            $categoryLabel = in_array($category, ['medical', 'outreach'], true)
                                ? 'Medical missions'
                                : (in_array($category, ['fellowship', 'worship'], true) ? 'Worship' : ucfirst($category));
                            $photo = $event->cover_photo
                                ? Storage::disk('public')->url($event->cover_photo)
                                : $eventPhotos[$loop->index % count($eventPhotos)];
                            $timeRange = $event->ends_at
                                ? $event->starts_at->format('g:i A') . ' – ' . $event->ends_at->format('g:i A')
                                : $event->starts_at->format('g:i A');
                            $isMedical = in_array($category, ['medical', 'outreach'], true);
                        @endphp
                        <article class="mission-event-card"
                                 data-category="{{ strtolower($categoryLabel) }}"
                                 data-search="{{ strtolower($event->title . ' ' . $event->location . ' ' . $event->short_description . ' ' . $categoryLabel) }}">
                            <div class="mission-event-photo">
                                <img src="{{ $photo }}" alt="{{ $categoryLabel }} event: {{ $event->title }}" loading="lazy">
                                <time class="mission-event-date" datetime="{{ $event->starts_at->toDateString() }}">
                                    <strong>{{ $event->starts_at->format('d') }}</strong>
                                    <span>{{ strtoupper($event->starts_at->format('M')) }}</span>
                                </time>
                                <span class="mission-event-category">{{ $categoryLabel }}</span>
                            </div>

                            <div class="mission-event-body">
                                <h2>{{ $event->title }}</h2>
                                @if ($event->location)
                                    <p class="mission-event-detail">
                                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                        <span>{{ $event->location }}</span>
                                    </p>
                                @endif
                                <p class="mission-event-detail">
                                    <i class="bi bi-clock" aria-hidden="true"></i>
                                    <span>{{ $timeRange }}</span>
                                </p>
                                @if ($event->short_description)
                                    <p class="mission-event-description">{{ $event->short_description }}</p>
                                @endif
                                <div class="mission-event-footer">
                                    <span class="mission-event-attendance">
                                        <i class="bi bi-people" aria-hidden="true"></i>
                                        @if ($event->capacity)
                                            {{ max(0, $event->capacity - $event->rsvp_count) }} seats left
                                        @else
                                            {{ $event->rsvp_count }} {{ $isMedical ? 'volunteers' : 'attending' }}
                                        @endif
                                    </span>
                                    <a class="mission-event-action" href="{{ route('events.show', $event) }}">
                                        {{ $isMedical ? 'Volunteer' : 'Register' }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
                <p class="mission-events-empty" id="mission-events-empty" hidden>No events match your search.</p>

                @if ($events->hasPages())
                    <div class="mt-6">{{ $events->appends(['tab' => $tab])->links() }}</div>
                @endif
            @else
                <p class="mission-events-empty">
                    {{ $tab === 'past' ? 'Past events will appear here.' : 'Check back soon for upcoming events.' }}
                </p>
            @endif
        </div>
        </main>

        <aside class="mission-sidebar mission-right-sidebar" aria-label="More from IUMMC">
            <section class="mission-right-card" aria-labelledby="mission-upcoming-title">
                <div class="mission-right-heading">
                    <span id="mission-upcoming-title">Upcoming missions</span>
                    <a href="{{ route('events.index') }}">View all</a>
                </div>
                @forelse ($upcomingMissions as $event)
                    @php
                        $isMedical = in_array(strtolower($event->category ?? ''), ['medical', 'outreach'], true);
                        $missionLocation = $event->venue ?: ($event->location ?: 'Location to be announced');
                    @endphp
                    <article class="mission-upcoming-item">
                        <time class="mission-upcoming-date" datetime="{{ $event->starts_at->toDateString() }}">
                            <strong>{{ $event->starts_at->format('d') }}</strong>
                            <span>{{ strtoupper($event->starts_at->format('M')) }}</span>
                        </time>
                        <div class="mission-upcoming-details">
                            <strong>{{ $event->title }}</strong>
                            <p>{{ $missionLocation }} · {{ $event->starts_at->format('g:i A') }}</p>
                            <small>{{ $event->rsvp_count }} {{ $isMedical ? 'volunteers' : 'attending' }}</small>
                        </div>
                    </article>
                @empty
                    <p class="mission-upcoming-details"><small>No upcoming missions yet.</small></p>
                @endforelse
            </section>

            <section class="mission-right-card" aria-labelledby="mission-people-title">
                <div class="mission-right-heading">
                    <span id="mission-people-title">Students to connect with</span>
                    <a href="{{ route('friends.index') }}">See all</a>
                </div>
                <p class="mission-follow-error" id="mission-follow-error" role="status" hidden></p>
                @forelse ($studentsToConnect as $student)
                    @php
                        $studentName = $student->full_name ?? $student->name;
                        $studentDetail = collect([
                            $student->profile?->course,
                            $student->university?->short_name ?? $student->university?->name,
                        ])->filter()->implode(' · ');
                    @endphp
                    <div class="mission-person">
                        <a class="mission-person-photo" href="{{ route('profile.show', $student) }}" aria-label="View {{ $studentName }}'s profile">
                            @if ($student->profile?->profile_photo)
                                <img src="{{ Storage::disk('public')->url($student->profile->profile_photo) }}" alt="">
                            @else
                                <span class="mission-person-initials">{{ strtoupper(substr($studentName, 0, 1)) }}</span>
                            @endif
                        </a>
                        <span class="mission-person-info">
                            <a class="mission-person-name" href="{{ route('profile.show', $student) }}"><strong>{{ $studentName }}</strong></a>
                            <small>{{ $studentDetail ?: 'IUMMC student' }}</small>
                        </span>
                        <button class="mission-person-add"
                                type="button"
                                data-follow-url="{{ route('follow.toggle', $student) }}"
                                data-user-name="{{ $studentName }}"
                                aria-label="Follow {{ $studentName }}"
                                title="Follow {{ $studentName }}">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                @empty
                    <p class="mission-person-info"><small>No students to suggest right now.</small></p>
                @endforelse
            </section>

            <section class="mission-featured-card" aria-labelledby="mission-featured-title">
                <span class="mission-featured-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <p>Featured fellowship</p>
                <h2 id="mission-featured-title">Campus Medical Missionaries</h2>
                <p class="mission-featured-description">United by faith, equipped to heal, and called to serve.</p>
                <div class="mission-featured-members" aria-label="Over 2,400 members">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=120&q=80" alt="">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" alt="">
                    <span>+2.4k members</span>
                </div>
                <button class="mission-featured-action" type="button">Join fellowship</button>
            </section>
        </aside>
    </div>

    <script>
        (() => {
            const search = document.getElementById('mission-event-search');
            const cards = Array.from(document.querySelectorAll('.mission-event-card'));
            const filters = Array.from(document.querySelectorAll('.mission-event-filter'));
            const count = document.getElementById('mission-events-count');
            const empty = document.getElementById('mission-events-empty');
            let activeFilter = 'all';

            const applyFilters = () => {
                const query = search.value.trim().toLowerCase();
                let visible = 0;

                cards.forEach((card) => {
                    const matchesCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
                    const matchesSearch = card.dataset.search.includes(query);
                    card.hidden = !(matchesCategory && matchesSearch);
                    if (!card.hidden) visible += 1;
                });

                count.textContent = `${visible} ${visible === 1 ? 'event' : 'events'}`;
                empty.hidden = visible !== 0;
            };

            search.addEventListener('input', applyFilters);
            filters.forEach((filter) => {
                filter.addEventListener('click', () => {
                    activeFilter = filter.dataset.filter;
                    filters.forEach((button) => {
                        const selected = button === filter;
                        button.classList.toggle('active', selected);
                        button.setAttribute('aria-pressed', String(selected));
                    });
                    applyFilters();
                });
            });

            const followError = document.getElementById('mission-follow-error');
            document.querySelectorAll('.mission-person-add[data-follow-url]').forEach((button) => {
                button.addEventListener('click', async () => {
                    if (button.disabled) return;

                    button.disabled = true;
                    followError.hidden = true;
                    try {
                        const response = await fetch(button.dataset.followUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                        });
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.error || 'Could not update this connection.');
                        }

                        const name = button.dataset.userName;
                        button.classList.toggle('is-following', data.following);
                        button.innerHTML = data.following
                            ? '<i class="bi bi-check-lg" aria-hidden="true"></i>'
                            : '<i class="bi bi-plus-lg" aria-hidden="true"></i>';
                        button.setAttribute('aria-label', `${data.following ? 'Unfollow' : 'Follow'} ${name}`);
                        button.title = `${data.following ? 'Unfollow' : 'Follow'} ${name}`;
                    } catch (error) {
                        followError.textContent = error.message;
                        followError.hidden = false;
                    } finally {
                        button.disabled = false;
                    }
                });
            });
        })();
    </script>
</x-app-layout>
