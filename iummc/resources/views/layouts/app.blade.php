<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>IUMMC | {{ $title ?? 'Home' }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

        /* ============================================================
           BASE
           ============================================================ */
        body {
            background: #f7f6fa;
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 0.95rem;
            line-height: 1.5;
            color: #2D3748;
        }

        /* ============================================================
           NAVBAR
           ============================================================ */
        .navbar {
            background: #ffffff;
            min-height: 70px;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            padding: 0;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            color: #171426;
            text-decoration: none;
            letter-spacing: .5px;
        }

        .brand span { color: #6d28d9; }

        .search-box {
            background: #eeebf1;
            border-radius: 30px;
            padding: 9px 18px;
            width: 350px;
            border: none;
            outline: none;
        }

        .nav-icon {
            color: #504758;
            font-size: 21px;
            margin-left: 22px;
            cursor: pointer;
            text-decoration: none;
        }

        .nav-icon:hover { color: #9c9aa1; }

        /* ============================================================
           MOBILE DRAWER (hamburger menu)
           ============================================================ */
        .hamburger-btn {
            display: none;
            background: transparent;
            border: none;
            color: #8b898f;
            font-size: 26px;
            cursor: pointer;
            padding: 4px 8px;
        }

        .hamburger-btn:hover { color: #f6c343; }

        .drawer-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        .drawer-backdrop.open { display: block; }

        .mobile-drawer {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            max-width: 82vw;
            height: 100vh;
            height: 100dvh;
            background: white;
            z-index: 1050;
            transform: translateX(-100%);
            transition: transform .28s ease;
            overflow-y: auto;
            box-shadow: 2px 0 12px rgba(0,0,0,.2);
        }

        .mobile-drawer.open { transform: translateX(0); }

        .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: #062c4f;
            color: white;
        }

        .drawer-header .brand { font-size: 22px; }
        .drawer-header .brand span { color: #f6c343; }

        .drawer-close {
            background: transparent;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .drawer-profile {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        .drawer-profile .avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #eeebf1;
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .drawer-profile .name {
            font-weight: 700;
            margin: 0;
        }

        .drawer-profile .meta {
            font-size: 13px;
            color: #777;
        }

        .drawer-menu { padding: 8px 0; }

        .drawer-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            font-size: 15px;
        }

        .drawer-menu a:hover {
            background: #eef4f8;
            color: #000;
        }

        .drawer-menu a i {
            font-size: 20px;
            margin-right: 14px;
            color: #17141f;
            width: 24px;
            text-align: center;
        }

        /* ============================================================
           MOBILE-ONLY ELEMENTS (hidden on desktop)
           ============================================================ */
        .mobile-only { display: none; }
        .mobile-nav-row { display: none; }

        /* ============================================================
           MOBILE LAYOUT (<= 991px)
           ============================================================ */
        @media (max-width: 991px) {

            .hamburger-btn { display: inline-block; }
            .navbar .search-box { display: none; }
            .navbar .desktop-nav-links { display: none; }
            .navbar .desktop-actions { display: none; }
            .mobile-only { display: inline-flex; }

            /* ---- ROW 1: brand + actions ---- */
            .navbar .navbar-row-1 {
                display: flex;
                align-items: center;
                justify-content: space-between;
                height: 56px;
                padding: 0 12px;
                gap: 8px;
            }

            /* ---- ROW 2: bottom nav tabs ---- */
            .mobile-nav-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                height: 54px;
                border-top: 1px solid rgba(255,255,255,.15);
                background: #f9f9f9;
            }

            .mobile-nav-row a {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #000;
                text-decoration: none;
                padding: 0;
                position: relative;
                transition: color .15s;
                line-height: 1;
                min-width: 10px;
            }

            .mobile-nav-row a i {
                font-size: 22px;
                line-height: 1;
                display: block;
            }

            .mobile-nav-row a:hover,
            .mobile-nav-row a.active { color: #1f1c17; }

            .mobile-nav-row a.active::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 20%;
                right: 20%;
                height: 3px;
                background: #f6c343;
                border-radius: 2px 2px 0 0;
            }

            .nav-badge {
                position: absolute;
                top: 6px;
                right: 22%;
                background: #dc3545;
                color: white;
                font-size: 10px;
                font-weight: 700;
                padding: 1px 5px;
                border-radius: 10px;
                min-width: 16px;
                text-align: center;
                line-height: 1.2;
            }

            /* ---- ROW 1: action buttons (search / plus) ---- */
            .mobile-icon-btn {
                color: white;
                font-size: 20px;
                padding: 6px;
                background: rgba(255,255,255,.1);
                border-radius: 50%;
                margin-left: 6px;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                border: none;
                cursor: pointer;
            }

            .mobile-icon-btn:hover {
                background: rgba(255,255,255,.2);
                color: #f6c343;
            }

            /* ---- Collapsible mobile search ---- */
            .mobile-search-wrap {
                display: none;
                width: 100%;
                padding: 8px 12px;
                background: #fff;
            }

            .mobile-search-wrap.open { display: block; }

            .mobile-search-wrap input {
                width: 100%;
                background: #f3f1f6;
                border: none;
                color: #211d2b;
                padding: 9px 14px;
                border-radius: 20px;
                outline: none;
            }

            .mobile-search-wrap input::placeholder {
                color: #817b89;
            }

            /* ---- Hide sidebars on mobile ---- */
            .left-sidebar,
            .right-sidebar { display: none; }

            .main-container {
                padding: 0 10px;
                margin-top: 14px;
            }
        }

        /* ============================================================
           EXTRA-SMALL SCREENS (<= 575px)
           ============================================================ */
        @media (max-width: 575px) {

            .navbar .navbar-row-1 {
                height: 52px;
                padding: 0 10px;
            }

            .mobile-nav-row {
                height: 50px;
            }

            .mobile-nav-row a i {
                font-size: 20px;
            }

            .mobile-nav-row a.active::after {
                left: 22%;
                right: 22%;
                height: 2.5px;
            }

            .nav-badge {
                top: 4px;
                right: 18%;
                font-size: 9px;
                padding: 1px 4px;
                min-width: 15px;
            }

            .mobile-icon-btn {
                width: 32px;
                height: 32px;
                font-size: 18px;
            }

            .brand { font-size: 20px; }
        }

        /* ============================================================
           PAGE / SIDEBARS / POSTS / ETC.
           ============================================================ */
        .main-container {
            max-width: 1400px;
            margin: 25px auto;
        }

        .sidebar-card {
            background: white;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .profile-card { text-align: center; }

        .profile-photo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f6c343;
        }

        .profile-card h5 {
            margin-top: 12px;
            margin-bottom: 3px;
            font-weight: 700;

        }

        .university {
            color: #777;
            font-size: 14px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 11px 5px;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 3px;
            font-size: 15px;
        }

        .menu-item:hover {
            background: #eef4f8;
            color: #062c4f;
        }

        .menu-item i {
            font-size: 19px;
            margin-right: 12px;
            color: #062c4f;
        }

        /* ---- CREATE POST ---- */
        .create-post {
            background: white;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            margin-bottom: 20px;
        }

        .create-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .create-top img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }

        .post-input {
            background: #f1f3f5;
            border-radius: 25px;
            padding: 12px 18px;
            flex-grow: 1;
            color: #777;
            cursor: pointer;
        }

        .post-actions {
            border-top: 1px solid #eee;
            margin-top: 15px;
            padding-top: 13px;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .post-action {
            cursor: pointer;
            color: #555;
            font-weight: 600;
        }

        .post-action:hover { color: #062c4f; }

        /* ---- POSTS ---- */
        .post {
            background: white;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .post-header {
            display: flex;
            align-items: center;
        }

        .post-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .post-user { margin-left: 12px; }

        .post-user h6 {
            margin: 0;
            font-weight: 700;
        }

        .post-user small { color: #777; }

        .post-menu {
            margin-left: auto;
            font-size: 20px;
            cursor: pointer;
        }

        .post-text {
            margin-top: 17px;
            line-height: 1.6;
        }

        .post-image {
            width: 100%;
            border-radius: 12px;
            margin-top: 15px;
            max-height: 450px;
            object-fit: cover;
        }

        .post-stats {
            display: flex;
            justify-content: space-between;
            color: #777;
            font-size: 14px;
            margin-top: 13px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .post-buttons {
            display: flex;
            justify-content: space-around;
            padding-top: 8px;
        }

        .post-button {
            border: none;
            background: transparent;
            color: #555;
            font-weight: 600;
            padding: 8px 25px;
            border-radius: 8px;
        }

        .post-button:hover { background: #f1f3f5; }

        .post-button.liked { color: #1877f2; }

        /* ---- RIGHT SIDEBAR ---- */
        .section-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .event-card {
            background: #062c4f;
            color: white;
            padding: 18px;
            border-radius: 12px;
        }

        .event-date {
            color: #f6c343;
            font-weight: 700;
            font-size: 14px;
        }

        .event-btn {
            background: #f6c343;
            border: none;
            color: #062c4f;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 7px;
            margin-top: 10px;
        }

        .community {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .community-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #eaf1f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            color: #062c4f;
        }

        .community-info { margin-left: 10px; }
        .community-info strong { display: block; font-size: 14px; }
        .community-info small { color: #777; }

        @media (max-width: 575px) {
            .post-button { padding: 8px 10px; font-size: 14px; }
}

        /* ============================================================
           COMMENTS
           ============================================================ */
        .comments-section {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #eee;
        }

        .comments-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 12px;
        }

        .comment-item {
            display: flex;
            gap: 10px;
        }

        .comment-item.reply {
            margin-left:0;
            margin-top: 8px;
        }

        .comment-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #062c4f;
            color: #f6c343;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .comment-body-wrap {
            background: #f1f3f5;
            border-radius: 12px;
            padding: 8px 12px;
            flex: 1;
            min-width: 0;
        }

        .comment-author {
            font-weight: 700;
            font-size: 13px;
            margin: 0 0 2px 0;
            color: #062c4f;
        }

        .comment-body-text {
            font-size: 14px;
            color: #2D3748;
            margin: 0;
            word-break: break-word;
            white-space: pre-line;
        }

        .comment-meta {
            font-size: 11px;
            color: #777;
            margin-top: 4px;
            padding-left: 4px;
        }

        .comment-meta button {
            background: none;
            border: none;
            color: #777;
            font-size: 11px;
            cursor: pointer;
            padding: 0;
            margin-left: 8px;
        }

        .comment-meta button:hover {
            color: #062c4f;
            text-decoration: underline;
        }

        .comment-meta button.delete-btn:hover {
            color: #dc3545;
        }

        /* Reply form */
        .reply-form {
            display: none;
            margin-top: 8px;
            margin-left: 44px;
        }

        .reply-form.open { display: flex; gap: 8px; }

        /* Composer inside post */
        .comment-composer {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .comment-composer form {
            flex: 1;
        }

        .comment-input {
            width: 100%;
            background: #f1f3f5;
            border: 1px solid transparent;
            border-radius: 20px;
            padding: 9px 14px;
            font-size: 14px;
            outline: none;
            transition: border-color .15s, background .15s;
        }

        .comment-input:focus {
            background: white;
            border-color: #062c4f;
        }
        .comment-input-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            width: 100%;
            background: #f1f3f5;
            border: 1px solid transparent;
            border-radius: 20px;
            padding: 4px 4px 4px 14px;
            transition: border-color .15s, background .15s;
        }

        .comment-input-wrap:focus-within {
            background: white;
            border-color: #062c4f;
        }

        .comment-input-wrap .comment-input {
            flex: 1 1 auto;
            min-width: 0;
            width: auto;
            background: transparent;
            border: none;
            padding: 6px 0;
            border-radius: 0;
            box-shadow: none;
        }

        .comment-input-wrap .comment-input:focus {
            background: transparent;
            border: none;
        }

        .comment-send-btn {
            background: #062c4f;
            color: white;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            cursor: pointer;
            flex-shrink: 0;
            transition: background .15s, transform .1s;
        }

        .comment-send-btn:hover { background: #094a7d; }
        .comment-send-btn:active { transform: scale(.94); }
        .comment-send-btn:disabled { background: #a0aec0; cursor: not-allowed; }
        .reply-form .comment-input-wrap { background: #f1f3f5; }

        .comment-empty {
            font-size: 13px;
            color: #999;
            text-align: center;
            padding: 8px 0;
        }
        .view-replies-btn {
            background: none;
            border: none;
            color: #062c4f;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 0;
            margin-top: 4px;
            margin-left: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .view-replies-btn:hover {
            text-decoration: underline;
        }

        .view-replies-btn i {
            font-size: 12px;
        }

        /* Replies area with a subtle left border (Facebook-style threading) */
        .comment-replies {
            margin-top: 6px;
            padding-left: 12px;
            border-left: 2px solid #e4e6eb;
        }

    </style>
    <style>
        :root {
            --feed-purple: #6d28d9;
            --feed-purple-dark: #5521ae;
            --feed-purple-soft: #eee9ff;
            --feed-page: #f7f6fa;
            --feed-text: #211d2b;
            --feed-muted: #777180;
            --feed-border: #e9e6ed;
        }

        body {
            background: var(--feed-page);
            color: var(--feed-text);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            min-height: 72px;
            background: #fff;
            border-bottom: 1px solid var(--feed-border);
            box-shadow: 0 2px 12px rgba(34, 25, 50, .04);
        }

        .navbar .navbar-row-1 {
            min-height: 72px;
            max-width: 1540px;
            margin: 0 auto;
            padding: 0 24px;
            gap: 18px;
        }

        .navbar .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex: 0 0 auto;
            font-size: 0;
        }

        .navbar .brand span { display: none; }

        .navbar .brand::before {
            content: 'I';
            display: inline-flex;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--feed-purple);
            box-shadow: 0 5px 12px rgba(109, 40, 217, .2);
            color: #fff;
            font-size: 25px;
            font-weight: 700;
        }

        .navbar .brand::after {
            content: 'IUMMC';
            color: var(--feed-text);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .navbar .search-box {
            flex: 0 1 440px;
            width: min(36vw, 440px);
            min-width: 160px;
            padding: 11px 20px;
            background: #f3f1f6;
            border-radius: 30px;
        }

        .navbar .desktop-nav-links {
            display: flex;
            flex: 1 1 auto;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .navbar .nav-icon {
            display: inline-flex;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            margin-left: 0;
            border-radius: 50%;
            background: #f3f1f6;
            color: #504758;
        }

        .navbar .nav-icon:hover { color: var(--feed-purple); }
        .navbar .desktop-nav-links .nav-icon[aria-current="page"] {
            background: var(--feed-purple-soft);
            color: var(--feed-purple);
        }

        .navbar .desktop-nav-links .nav-icon,
        .navbar .desktop-actions .nav-icon { position: relative; }

        .navbar .desktop-nav-links .nav-badge,
        .mobile-nav-row .nav-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            display: inline-flex;
            min-width: 20px;
            height: 20px;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
            border: 2px solid #fff;
            border-radius: 999px;
            background: #e5484d;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(26, 20, 36, .2);
        }

        .navbar a[title="Messages"] .nav-badge { background: var(--feed-purple); }

        .profile-avatar,
        .mobile-profile-avatar,
        .sidebar-profile-avatar { position: relative; }

        .profile-avatar img,
        .mobile-profile-avatar img,
        .drawer-profile .avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .comment-avatar img {
            width: 100%;
            height: 100%;
            border-radius: inherit;
            object-fit: cover;
        }

        .sidebar-profile-avatar .online-indicator {
            right: -4px;
            bottom: -3px;
            width: 15px;
            height: 15px;
            border-width: 3px;
        }

        .online-indicator {
            position: absolute;
            z-index: 2;
            right: -4px;
            bottom: -2px;
            width: 11px;
            height: 11px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
        }

        .navbar .mobile-search-wrap { display: none; }

        .mobile-drawer {
            height: 100vh;
            height: 100dvh;
        }

        .drawer-header {
            background: var(--feed-purple);
        }

        .drawer-header .brand,
        .drawer-header .brand span { color: #fff; }

        .drawer-header .brand span { color: #e7dcff; }

        .drawer-close:hover { color: #e7dcff; }

        .drawer-profile {
            border-bottom-color: var(--feed-border);
        }

        .drawer-profile .avatar {
            position: relative;
            background: var(--feed-purple);
            color: #fff;
            box-shadow: 0 0 0 3px var(--feed-purple-soft);
        }

        .drawer-profile .avatar .online-indicator {
            right: -4px;
            bottom: -2px;
            width: 13px;
            height: 13px;
            border-width: 2px;
        }

        .drawer-profile .name { color: var(--feed-text); }
        .drawer-profile .meta { color: var(--feed-muted); }

        .drawer-menu a { color: var(--feed-text); }
        .drawer-menu a i { color: var(--feed-purple); }

        .drawer-menu a:hover {
            background: var(--feed-purple-soft);
            color: var(--feed-purple-dark);
        }

        .main-container {
            max-width: 1540px;
            margin: 28px auto;
            padding-right: 24px;
            padding-left: 24px;
        }

        .feed-welcome {
            margin-bottom: 22px;
            padding: 22px 26px;
            border: 1px solid #e9defd;
            border-radius: 18px;
            background: linear-gradient(110deg, #fff 0%, #f6f0ff 100%);
            box-shadow: 0 4px 16px rgba(34, 25, 50, .04);
        }

        .feed-welcome h1 {
            margin: 0;
            color: var(--feed-purple);
            font-size: clamp(1.15rem, 2vw, 1.55rem);
            font-weight: 800;
            letter-spacing: .015em;
            line-height: 1.3;
        }

        .feed-welcome p {
            margin: 7px 0 0;
            color: var(--feed-text);
            font-size: 1rem;
        }

        .feed-welcome .feed-welcome-greeting {
            display: block;
            margin-bottom: 5px;
            color: var(--feed-muted);
            font-size: .92rem;
            font-weight: 600;
        }

        .sidebar-card,
        .create-post,
        .post {
            border: 1px solid var(--feed-border);
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(34, 25, 50, .04);
        }

        .menu-item i { color: #211d2b; }

        .left-sidebar > .sidebar-card:nth-child(2) .menu-item:first-child i,
        .menu-item:hover i { color: var(--feed-purple); }

        .menu-item:hover {
            background: var(--feed-purple-soft);
            color: var(--feed-purple-dark);
        }

        .create-post { border-radius: 20px; }

        .create-post .composer-avatar {
            flex: 0 0 45px;
            background: var(--feed-purple) !important;
            color: #fff !important;
        }

        .post-input {
            min-width: 0;
            background: #f3f1f6;
            border-radius: 26px;
            padding: 12px 18px;
            font-size: 15px;
        }

        .post-input:focus {
            background: #f3f1f6;
            box-shadow: 0 0 0 2px #e4d9ff;
        }

        .post-actions {
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 8px;
            border-top: 1px solid #eeeaf1;
        }

        .composer-quick-actions {
            display: flex;
            flex: 1 1 auto;
            align-items: center;
            justify-content: space-around;
            gap: 6px;
        }

        .composer-action {
            flex: 1 1 0;
            min-width: 0;
            padding: 7px 5px;
            border-radius: 9px;
            color: #696473;
            font-size: 13px;
            white-space: nowrap;
        }

        .composer-action i { margin-right: 4px; }

        .composer-action:disabled {
            opacity: 1;
            cursor: not-allowed;
        }

        .composer-action:disabled:hover {
            background: transparent;
            color: #696473;
        }

        .post-actions > .form-select {
            flex: 0 1 190px;
            min-height: 34px;
            border-color: #e8e4ec;
            border-radius: 9px;
            font-size: 12px;
        }

        .composer-submit {
            min-height: 36px;
            margin-left: auto;
            padding: 7px 20px;
            border: 0;
            border-radius: 9px;
            background: var(--feed-purple);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            transition: background .15s, transform .1s;
        }

        .composer-submit:hover { background: var(--feed-purple-dark); }
        .composer-submit:active { transform: scale(.98); }

        .post { border-radius: 20px; }

        .post-avatar {
            flex: 0 0 48px;
        }

        .post-user {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .post-image { height: auto; }

        .post-single-media {
            display: flex;
            justify-content: center;
            overflow: hidden;
        }

        .post-single-image {
            max-height: min(75vh, 600px);
            object-fit: contain;
        }

        .post-body-text {
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        .post-body-text.collapsed:not(.expanded) {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
        }

        .post-see-more {
            margin-top: 6px;
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--feed-purple);
            font-size: 13px;
            font-weight: 700;
        }

        .post-see-more:hover { color: var(--feed-purple-dark); }
        .post-see-more[hidden] { display: none; }

        .post-action-bar {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 4px;
            padding: 6px 8px;
            border-top: 1px solid #eeeaf1;
        }

        .post-action-button {
            display: flex;
            min-width: 0;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 4px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #65676b;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            transition: background-color .15s, color .15s;
        }

        .post-action-button:hover {
            background: #f2f3f5;
            color: #303338;
        }

        .post-action-button:focus-visible {
            outline: 2px solid var(--feed-purple);
            outline-offset: 1px;
        }

        .post-action-button i {
            flex: 0 0 auto;
            font-size: 18px;
            line-height: 1;
        }

        .post-action-button.liked,
        .post-action-button[data-liked="true"] {
            color: #1877f2;
        }

        .post-action-button:disabled {
            cursor: wait;
            opacity: .65;
        }

        .sidebar-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 16px;
        }

        .sidebar-section-heading h2 {
            margin: 0;
            color: var(--feed-text);
            font-size: 15px;
            font-weight: 700;
        }

        .sidebar-heading-link,
        .sidebar-see-all {
            color: var(--feed-purple);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .sidebar-heading-link:hover,
        .sidebar-see-all:hover { color: var(--feed-purple-dark); }

        .sidebar-icon-button {
            display: inline-flex;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--feed-muted);
        }

        .sidebar-icon-button:hover { background: var(--feed-purple-soft); color: var(--feed-purple); }

        .group-sidebar { padding: 16px; }
        .group-sidebar .sidebar-section-heading { margin-bottom: 10px; }

        .group-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 2px;
            color: inherit;
            text-decoration: none;
        }

        .group-link:hover .group-details strong { color: var(--feed-purple); }

        .group-avatar {
            display: inline-flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--feed-purple);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .group-avatar-lilac { background: #8b5cf6; }

        .group-details,
        .suggested-person-details {
            display: flex;
            min-width: 0;
            flex-direction: column;
        }

        .group-details strong,
        .suggested-person-details strong {
            overflow: hidden;
            color: var(--feed-text);
            font-size: 12px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .group-details small,
        .suggested-person-details small {
            color: var(--feed-muted);
            font-size: 10px;
        }

        .sidebar-see-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 7px;
        }

        .sidebar-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 5px 10px;
            padding: 0 4px;
            color: #928c99;
            font-size: 10px;
        }

        .sidebar-footer a {
            color: inherit;
            text-decoration: none;
        }

        .sidebar-footer a:hover { color: var(--feed-purple); }
        .sidebar-footer span { flex-basis: 100%; }

        .upcoming-events,
        .people-suggestions { padding: 18px; }

        .event-list-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .event-list-item + .event-list-item {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f0edf3;
        }

        .event-date-tile {
            display: flex;
            width: 46px;
            height: 50px;
            flex: 0 0 46px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--feed-purple-soft);
            color: var(--feed-purple);
        }

        .event-date-tile strong { font-size: 18px; line-height: 1.1; }
        .event-date-tile span { font-size: 9px; font-weight: 700; letter-spacing: .6px; }

        .event-list-details { min-width: 0; }

        .event-list-details h3 {
            margin: 1px 0 3px;
            color: var(--feed-text);
            font-size: 13px;
            font-weight: 700;
        }

        .event-list-details p {
            margin: 0 0 5px;
            color: var(--feed-muted);
            font-size: 11px;
        }

        .event-list-details > span {
            color: var(--feed-purple);
            font-size: 10px;
            font-weight: 600;
        }

        .suggested-person {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .suggested-person + .suggested-person { margin-top: 14px; }

        .suggested-person-avatar {
            display: inline-flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f1eaff;
            color: var(--feed-purple);
            font-size: 12px;
            font-weight: 700;
        }

        .suggested-person-avatar-blue { background: #e8f1ff; color: #3b70c9; }
        .suggested-person-details { flex: 1 1 auto; }

        .add-person-button {
            display: inline-flex;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            align-items: center;
            justify-content: center;
            border: 1px solid #e8ddff;
            border-radius: 50%;
            background: #fff;
            color: var(--feed-purple);
        }

        .add-person-button:hover { background: var(--feed-purple-soft); }

        .featured-community {
            overflow: hidden;
            padding: 19px;
            border: 1px solid #e5dbff;
            border-radius: 18px;
            background: linear-gradient(145deg, #f3edff 0%, #fff 72%);
            box-shadow: 0 4px 16px rgba(34, 25, 50, .04);
        }

        .featured-community-icon {
            display: inline-flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            margin-bottom: 11px;
            border-radius: 12px;
            background: var(--feed-purple);
            color: #fff;
            font-size: 18px;
        }

        .featured-community > p:first-of-type {
            margin: 0 0 4px;
            color: var(--feed-purple);
            font-size: 11px;
            font-weight: 700;
        }

        .featured-community h2 {
            margin: 0 0 6px;
            color: var(--feed-text);
            font-size: 17px;
            font-weight: 700;
        }

        .featured-community-description {
            margin: 0 0 12px;
            color: var(--feed-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .featured-community-members {
            display: block;
            margin-bottom: 12px;
            color: var(--feed-muted);
            font-size: 11px;
        }

        .featured-community-members i { color: var(--feed-purple); }

        .featured-community-button {
            width: 100%;
            padding: 8px 12px;
            border: 0;
            border-radius: 9px;
            background: var(--feed-purple);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .featured-community-button:hover { background: var(--feed-purple-dark); }

        .comment-input-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            width: 100%;
            padding: 4px 4px 4px 14px;
            background: #f3f1f6;
            border: 1px solid transparent;
            border-radius: 20px;
            transition: border-color .15s, background .15s;
        }

        .comment-input-wrap:focus-within {
            background: #fff;
            border-color: var(--feed-purple);
        }

        .comment-input-wrap .comment-input {
            flex: 1 1 auto;
            min-width: 0;
            width: auto;
            padding: 6px 0;
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .comment-input-wrap .comment-input:focus {
            background: transparent;
            border: 0;
        }

        .comment-send-btn {
            display: inline-flex;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: var(--feed-purple);
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            transition: background .15s, transform .1s;
        }

        .comment-send-btn:hover { background: var(--feed-purple-dark); }
        .comment-send-btn:active { transform: scale(.94); }
        .comment-send-btn:disabled { background: #a0aec0; cursor: not-allowed; }

        @media (min-width: 992px) {
            .main-container > .row {
                display: grid;
                grid-template-columns: minmax(220px, 270px) minmax(0, 1fr) minmax(230px, 290px);
                gap: 24px;
                margin: 0;
            }

            .main-container > .row > [class*="col-"] {
                width: auto;
                max-width: none;
                padding: 0;
            }

            .left-sidebar {
                position: sticky;
                top: 96px;
                align-self: start;
            }
        }

        @media (min-width: 992px) and (max-width: 1199px) {
            .composer-quick-actions { flex-basis: 100%; }
            .post-actions > .form-select { flex: 1 1 auto; }
        }

        @media (max-width: 991px) {
            .navbar .navbar-row-1 {
                height: auto;
                min-height: 0;
                flex-wrap: wrap;
                padding: 8px 12px 0;
                gap: 8px;
            }

            .navbar .brand { gap: 8px; }

            .navbar .brand::before {
                width: 36px;
                height: 36px;
                border-radius: 11px;
                font-size: 21px;
            }

            .navbar .brand::after { font-size: 18px; }

            .navbar .desktop-actions {
                display: none !important;
            }

            .navbar .desktop-nav-links { display: none !important; }

            .mobile-only {
                display: inline-flex !important;
                gap: 8px;
            }

            .mobile-only .mobile-icon-btn { display: inline-flex !important; }
            .hamburger-btn { display: inline-block !important; }

            .mobile-profile-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 3px;
                text-decoration: none;
            }

            .mobile-profile-avatar {
                display: inline-flex;
                width: 34px;
                height: 34px;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: var(--feed-purple);
                color: #fff;
                font-size: 13px;
                font-weight: 700;
            }

            .mobile-profile-avatar .online-indicator {
                right: -4px;
                bottom: -2px;
            }

            .mobile-profile-avatar img,
            .profile-avatar img,
            .drawer-profile .avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .mobile-nav-row {
                position: fixed;
                z-index: 1030;
                right: 0;
                bottom: 0;
                left: 0;
                display: flex !important;
                height: calc(60px + env(safe-area-inset-bottom, 0px));
                align-items: center;
                justify-content: space-between;
                padding: 0 8px env(safe-area-inset-bottom, 0px);
                border-top: 1px solid var(--feed-border);
                background: rgba(255, 255, 255, .97);
                box-shadow: 0 -4px 16px rgba(34, 25, 50, .06);
            }

            .mobile-nav-row a {
                color: #211d2b;
                overflow: visible;
            }

            .mobile-nav-row a:not([title="Create post"]) {
                width: 42px;
                height: 42px;
                flex: 0 1 52px;
                border-radius: 50%;
                background: #f3f1f6;
            }

            .mobile-nav-row a:hover,
            .mobile-nav-row a.active { color: var(--feed-purple); }

            .mobile-nav-row a.active {
                background: var(--feed-purple-soft);
            }

            .mobile-nav-row a.active::after { display: none; }

            .mobile-nav-row a[title="Create post"] {
                width: 44px;
                height: 44px;
                flex: 0 0 44px;
                border-radius: 50%;
                background: #f3f1f6;
                color: var(--feed-purple);
            }

            .mobile-nav-row a[title="Create post"] i { font-size: 22px; }
            .mobile-nav-row a[title="Create post"]:hover { color: var(--feed-purple-dark); }
            .mobile-nav-row .nav-badge {
                top: 1px;
                right: calc(50% - 22px);
            }

            .mobile-icon-btn {
                background: var(--feed-purple-soft);
                color: var(--feed-purple);
            }

            .mobile-icon-btn:hover {
                background: #e2d7ff;
                color: var(--feed-purple-dark);
            }

            .navbar .mobile-search-wrap {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                z-index: 1030;
                width: 100%;
                padding: 8px 12px;
                background: #fff;
                border-top: 1px solid var(--feed-border);
                box-shadow: 0 8px 14px rgba(34, 25, 50, .08);
            }

            .navbar .mobile-search-wrap.open { display: block; }

            .navbar .mobile-search-wrap input {
                width: 100%;
                padding: 9px 14px;
                border: 1px solid transparent;
                border-radius: 20px;
                outline: none;
                background: #f3f1f6;
                color: var(--feed-text);
            }

            .navbar .mobile-search-wrap input::placeholder { color: #817b89; }

            .left-sidebar,
            .right-sidebar { display: none; }

            .main-container {
                margin: 16px auto 24px;
                padding-right: 12px;
                padding-left: 12px;
            }

            .main-container > .row { margin-right: 0; margin-left: 0; }

            .main-container > .row > [class*="col-"] {
                padding-right: 0;
                padding-left: 0;
            }

            body { padding-bottom: calc(68px + env(safe-area-inset-bottom, 0px)); }
        }

        @media (max-width: 575px) {
            .feed-welcome {
                margin-bottom: 16px;
                padding: 17px 18px;
                border-radius: 16px;
            }

            .feed-welcome p { font-size: .92rem; }

            .navbar .navbar-row-1 {
                height: auto;
                min-height: 0;
                padding-right: 10px;
                padding-left: 10px;
            }

            .navbar .brand::before {
                width: 32px;
                height: 32px;
                border-radius: 10px;
                font-size: 19px;
            }

            .navbar .brand::after { font-size: 16px; }

            .mobile-nav-row a i { font-size: 20px; }
            .mobile-nav-row a:not([title="Create post"]) { width: 38px; height: 38px; }
            .mobile-nav-row a[title="Create post"] { width: 40px; height: 40px; flex-basis: 40px; }

            .main-container {
                margin-top: 12px;
                padding-right: 10px;
                padding-left: 10px;
            }

            .create-post,
            .post {
                padding: 14px;
                margin-bottom: 14px;
                border-radius: 16px;
            }

            .create-top { gap: 9px; }

            .post-actions {
                flex-wrap: wrap;
                gap: 8px;
                justify-content: space-between;
            }

            .post-actions .form-select {
                flex: 1 1 100%;
                max-width: none !important;
            }

            .composer-quick-actions { flex-basis: 100%; }
            .composer-action { font-size: 11px; }
            .post-actions > .form-select { flex: 1 1 auto; }
            .composer-submit { padding-right: 18px; padding-left: 18px; }

            .post-stats {
                gap: 8px;
                font-size: 11px;
            }

            .post-stats > span:last-child { text-align: right; }
            .post-buttons { gap: 2px; }

            .comment-composer { gap: 7px; }

            .comment-avatar {
                width: 30px;
                height: 30px;
                flex: 0 0 30px;
            }

            .reply-form { margin-left: 0; }
        }

        @media (max-width: 575px) {
            .post-action-bar {
                gap: 2px;
                padding-right: 6px;
                padding-left: 6px;
            }

            .post-action-button {
                flex-direction: column;
                gap: 4px;
                min-height: 48px;
                padding: 6px 2px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================
         NAVBAR
         ============================================================ -->
    <nav class="navbar">
        <!-- ROW 1: brand + actions -->
        <div class="container-fluid navbar-row-1">
            <button class="hamburger-btn" onclick="openDrawer()" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>

            <a href="{{ route('dashboard') }}" class="brand">
                <img src="https://i.pinimg.com/736x/07/8e/0a/078e0a13bfb9082fe59bdbf7130b671e.jpg" alt="IUMMC" class="brand-logo" height="60" width="60">
            </a>

{{-- Search --}}
            <div class="relative search-box-wrap">
                <input type="search"
                       id="navSearchInput"
                       class="search-box ms-3"
                       placeholder="Search IUMMC..."
                       autocomplete="off">
                <div id="navSearchDropdown"
                     class="hidden absolute top-full left-3 right-3 mt-1 bg-white rounded-xl shadow-xl border border-gray-200 z-50 overflow-hidden max-h-96 overflow-y-auto">
                </div>
            </div>


            {{-- Mobile actions --}}
            <div class="mobile-only ms-auto align-items-center">
                <button class="mobile-icon-btn" onclick="toggleMobileSearch()" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('profile.edit') }}" class="mobile-profile-link" title="Profile" aria-label="Profile">
                    <span class="mobile-profile-avatar">
                        @if (auth()->user()->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                                 alt="{{ auth()->user()->full_name ?? auth()->user()->name }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name ?? '?', 0, 1)) }}
                        @endif
                        <span class="online-indicator" aria-label="Online"></span>
                    </span>
                </a>
            </div>

            {{-- Desktop primary navigation --}}
            <div class="desktop-nav-links">
                <a href="{{ route('dashboard') }}"
                   class="nav-icon"
                   title="Home"
                   aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">
                    <i class="bi bi-house-fill"></i>
                </a>
                               <a href="{{ route('profile.show', auth()->user()) }}?tab=friends" class="nav-icon" title="Friends" aria-label="Friends">
                    <i class="bi bi-people-fill"></i>
                </a>

                <a href="{{ route('dashboard') }}" class="nav-icon" title="Create post" aria-label="Create post">
                    <i class="bi bi-plus-square-fill"></i>
                </a>

                              <a href="{{ route('messages.index') }}" class="nav-icon relative" title="Messages">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span class="nav-badge" id="messagesBadge" style="display:none;">0</span>
                </a>

                <div class="relative" id="notificationsWrapper">
                    <button type="button"
                            id="notificationsBtn"
                            class="nav-icon bg-transparent border-0"
                            title="Notifications"
                            aria-label="Notifications">
                        <i class="bi bi-bell-fill"></i>
                        <span class="nav-badge" id="notificationsBadge" style="display:none;">0</span>
                    </button>

                    <div id="notificationsDropdown"
                         class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-200 z-50 overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                            <h3 class="font-bold text-gray-900">Notifications</h3>
                            <button type="button" id="markAllReadBtn" class="text-xs text-purple-700 hover:underline font-semibold">
                                Mark all as read
                            </button>
                        </div>
                        <div id="notificationsList" class="max-h-96 overflow-y-auto">
                            <p class="text-center text-gray-500 text-sm py-8">Loading…</p>
                        </div>
                        <a href="{{ route('notifications.index') }}"
                           class="block text-center py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50 border-t border-gray-100">
                            View all notifications
                        </a>
                    </div>
                </div>


            </div>

            {{-- Desktop profile action --}}
            <div class="desktop-actions d-flex align-items-center ms-auto">
                <a href="{{ route('profile.edit') }}" class="nav-icon" title="Profile">
                    <span class="profile-avatar d-inline-flex align-items-center justify-content-center"
                          style="width:40px;height:40px;border-radius:50%;background:#f6c343;color:#062c4f;font-weight:700;">
                        @if (auth()->user()->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                                 alt="{{ auth()->user()->full_name ?? auth()->user()->name }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name ?? '?', 0, 1)) }}
                        @endif
                        <span class="online-indicator" aria-label="Online"></span>
                    </span>
                </a>
            </div>
        </div>

        {{-- Collapsible mobile search --}}
        <div class="mobile-search-wrap" id="mobileSearchWrap">
            <input type="text" placeholder="Search IUMMC...">
        </div>

        <!-- ROW 2: mobile bottom tabs -->
        <div class="mobile-nav-row">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Home">
                <i class="bi bi-house-door-fill"></i>
            </a>
                           <a href="{{ route('profile.show', auth()->user()) }}?tab=friends" class="nav-icon" title="Friends" aria-label="Friends">
                    <i class="bi bi-people-fill"></i>
                </a>
            <a href="{{ route('dashboard') }}" title="Create post">
                <i class="bi bi-plus-square-fill"></i>
            </a>
                            <a href="{{ route('messages.index') }}" class="nav-icon relative" title="Messages">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span class="nav-badge" id="messagesBadge" style="display:none;">0</span>
                </a>


                <a href="{{ route('notifications.index') }}" title="Notifications" class="relative">
                    <i class="bi bi-bell-fill"></i>
                    <span class="nav-badge" id="mobileNotificationsBadge" style="display:none;">0</span>
                </a>


        </div>
    </nav>

    <!-- ============================================================
         MOBILE DRAWER
         ============================================================ -->
    <div class="drawer-backdrop" id="drawerBackdrop" onclick="closeDrawer()"></div>

    <aside class="mobile-drawer" id="mobileDrawer">
        <div class="drawer-header">
            <span class="brand">IUM<span>MC</span></span>
            <button class="drawer-close" onclick="closeDrawer()" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="drawer-profile">
            <div class="avatar">
                @if (auth()->user()->profile?->profile_photo)
                    <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                         alt="{{ auth()->user()->full_name ?? auth()->user()->name }}">
                @else
                    {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name ?? '?', 0, 1)) }}
                @endif
                <span class="online-indicator" aria-label="Online"></span>
            </div>
            <p class="name">{{ auth()->user()->full_name ?? auth()->user()->name }}</p>
            <p class="meta">{{ auth()->user()->university->name ?? 'No university set' }}</p>
        </div>

        <nav class="drawer-menu">
            <a href="{{ route('dashboard') }}"><i class="bi bi-house-fill"></i> Home</a>
            <a href="{{ route('profile.edit') }}"><i class="bi bi-person-fill"></i> My Profile</a>
            <a href="#"><i class="bi bi-people-fill"></i> Communities</a>
            <a href="#"><i class="bi bi-book-half"></i> God's Word</a>
            <a href="#"><i class="bi bi-heart-pulse-fill"></i> Medical Missionary</a>
            <a href="{{ route('events.index') }}">
            <i class="bi bi-calendar-event-fill"></i> Events
</a>
            <a href="#"><i class="bi bi-briefcase-fill"></i> Mission Opportunities</a>
            <a href="#"><i class="bi bi-bookmark-fill"></i> Saved Posts</a>
            <a href="#"><i class="bi bi-gear-fill"></i> Settings</a>
            <a href="#"><i class="bi bi-question-circle-fill"></i> Help &amp; Support</a>

            <div style="border-top: 1px solid #eee; margin-top: 8px; padding-top: 8px;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       style="color: #dc3545;">
                        <i class="bi bi-box-arrow-right" style="color: #dc3545 !important;"></i>
                        Log Out
                    </a>
                </form>
            </div>
        </nav>
    </aside>

    <!-- ============================================================
         PAGE CONTENT
         ============================================================ -->
    {{ $slot }}

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- App scripts -->
      <script>
        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = String(value ?? '');
            return element.innerHTML;
        }

        // ================================================================
        // GLOBAL: Like button (AJAX)
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.like-btn');
                if (!btn || btn.disabled) return;

                e.preventDefault();
                const postId = btn.dataset.postId;
                btn.disabled = true;

                fetch(`/posts/${postId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                })
                .then(r => {
                    if (!r.ok) throw new Error(`Like request failed (${r.status})`);
                    return r.json();
                })
                .then(data => {
                    btn.dataset.liked = data.liked ? 'true' : 'false';
                    btn.classList.toggle('liked', data.liked);
                    btn.setAttribute('aria-pressed', data.liked ? 'true' : 'false');

                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = data.liked
                            ? 'bi bi-hand-thumbs-up-fill text-lg'
                            : 'bi bi-hand-thumbs-up text-lg';
                    }

                    const article = btn.closest('article, .post');
                    if (article) {
                        const count = article.querySelector('.like-count');
                        if (count) count.textContent = data.count;
                    }
                })
                .catch(err => console.error('Like failed:', err))
                .finally(() => btn.disabled = false);
            });
        });

        // ================================================================
        // GLOBAL: Expand long feed posts
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            const postTexts = Array.from(document.querySelectorAll('.post-text'));

            function updatePostText(postText) {
                const text = postText.querySelector('.post-body-text');
                const toggle = postText.querySelector('.post-see-more');
                if (!text || !toggle) return;

                const wasExpanded = text.classList.contains('expanded');
                text.classList.remove('expanded');
                text.classList.add('collapsed');
                if (text.scrollHeight <= text.clientHeight + 1) {
                    text.classList.remove('collapsed');
                    toggle.hidden = true;
                    toggle.textContent = 'See more';
                    toggle.setAttribute('aria-expanded', 'false');
                    return;
                }

                toggle.hidden = false;
                if (wasExpanded) {
                    text.classList.add('expanded');
                    toggle.textContent = 'See less';
                    toggle.setAttribute('aria-expanded', 'true');
                } else {
                    toggle.textContent = 'See more';
                    toggle.setAttribute('aria-expanded', 'false');
                }

            }

            postTexts.forEach(function (postText) {
                updatePostText(postText);
                const text = postText.querySelector('.post-body-text');
                const toggle = postText.querySelector('.post-see-more');
                if (!text || !toggle) return;

                toggle.addEventListener('click', function () {
                    const expanded = text.classList.toggle('expanded');
                    toggle.textContent = expanded ? 'See less' : 'See more';
                    toggle.setAttribute('aria-expanded', String(expanded));
                });
            });

            window.addEventListener('resize', function () {
                postTexts.forEach(updatePostText);
            });
        });

        // ================================================================
        // MOBILE DRAWER
        // ================================================================
        function openDrawer() {
            document.getElementById('mobileDrawer').classList.add('open');
            document.getElementById('drawerBackdrop').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeDrawer() {
            document.getElementById('mobileDrawer').classList.remove('open');
            document.getElementById('drawerBackdrop').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDrawer();
        });

        // ================================================================
        // MOBILE SEARCH TOGGLE
        // ================================================================
        function toggleMobileSearch() {
            const wrap = document.getElementById('mobileSearchWrap');
            wrap.classList.toggle('open');
            if (wrap.classList.contains('open')) {
                wrap.querySelector('input').focus();
            }
        }

        // ================================================================
        // COMMENTS
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {

            // Toggle comments section
            document.querySelectorAll('.comment-toggle-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const article = btn.closest('article, .post');
                    const section = article.querySelector('.comments-section');
                    const isHidden = section.classList.contains('hidden');

                    if (isHidden) {
                        section.classList.remove('hidden');
                        loadComments(article.dataset.postId, section);
                    } else {
                        section.classList.add('hidden');
                    }
                });
            });

            // Submit new top-level comment
            document.querySelectorAll('.comment-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const input = form.querySelector('.comment-input');
                    const sendBtn = form.querySelector('.comment-send-btn');
                    const body = input.value.trim();
                    if (!body) return;

                    if (sendBtn) sendBtn.disabled = true;

                    postComment(form.dataset.postId, body, null, form, function () {
                        if (sendBtn) sendBtn.disabled = false;
                    });
                });
            });
        });

        function loadComments(postId, section) {
            const list = section.querySelector('.comments-list');
            if (!list) return;
            list.innerHTML = '<div class="comment-empty">Loading…</div>';

            fetch(`/posts/${postId}/comments`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(r => {
                if (!r.ok) throw new Error(`Load comments failed (${r.status})`);
                return r.json();
            })
            .then(data => {
                list.innerHTML = '';
                if (!data.comments || data.comments.length === 0) {
                    list.innerHTML = '<div class="comment-empty">No comments yet. Be the first!</div>';
                } else {
                    data.comments.forEach(c => list.appendChild(renderComment(c, postId)));
                }
                updateCommentCount(section.closest('article, .post'), data.count);
            })
            .catch(err => {
                console.error('Load comments failed:', err);
                list.innerHTML = '<div class="comment-empty">Could not load comments.</div>';
            });
        }

        function postComment(postId, body, parentId, formEl, callback, onSuccess) {
            const article = formEl.closest('article, .post');
            const section = article.querySelector('.comments-section');
            const list = section.querySelector('.comments-list');
            const input = formEl.querySelector('.comment-input');
            const sendBtn = formEl.querySelector('.comment-send-btn');
            let error = formEl.querySelector('.comment-error');

            if (!error) {
                error = document.createElement('p');
                error.className = 'comment-error text-sm text-red-600 mt-1';
                error.setAttribute('role', 'alert');
                formEl.appendChild(error);
            }
            error.textContent = '';
            if (sendBtn) sendBtn.disabled = true;

            fetch(`/posts/${postId}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ body: body, parent_id: parentId }),
            })
            .then(async r => {
                const text = await r.text();
                let data;
                try { data = JSON.parse(text); }
                catch (e) {
                    console.error('Non-JSON response:', text.substring(0, 500));
                    throw new Error('Server returned non-JSON response');
                }
                if (!r.ok) {
                    console.error('Server error:', data);
                    throw new Error(data.message || data.error || 'Server error');
                }
                return data;
            })
            .then(data => {
                if (!data.comment) {
                    throw new Error('The server response did not include the saved comment.');
                }

                if (input) input.value = '';
                const empty = list.querySelector('.comment-empty');
                if (empty) empty.remove();

                const node = renderComment(data.comment, postId);

                if (parentId) {
                    const parentItem = list.querySelector(`[data-comment-id="${parentId}"]`);
                    if (parentItem) {
                        let repliesArea = parentItem.querySelector('.comment-replies');
                        if (!repliesArea) {
                            repliesArea = document.createElement('div');
                            repliesArea.className = 'comment-replies';
                            parentItem.querySelector('.comment-body-wrap').appendChild(repliesArea);
                        }
                        repliesArea.style.display = 'block';
                        repliesArea.appendChild(node);

                        const viewBtn = parentItem.querySelector('.view-replies-btn');
                        if (viewBtn) {
                            viewBtn.innerHTML = `<i class="bi bi-arrow-return-right"></i> Hide replies`;
                        } else {
                            const btn = document.createElement('button');
                            btn.className = 'view-replies-btn';
                            btn.dataset.commentId = parentId;
                            btn.innerHTML = `<i class="bi bi-arrow-return-right"></i> Hide replies`;
                            parentItem.querySelector('.comment-meta').after(btn);

                            btn.addEventListener('click', function (e) {
                                e.preventDefault();
                                const showing = repliesArea.style.display !== 'none';
                                if (showing) {
                                    repliesArea.style.display = 'none';
                                    btn.innerHTML = `<i class="bi bi-arrow-return-right"></i> View ${repliesArea.children.length} replies`;
                                } else {
                                    repliesArea.style.display = 'block';
                                    btn.innerHTML = `<i class="bi bi-arrow-return-right"></i> Hide replies`;
                                }
                            });
                        }
                    }
                } else {
                    list.appendChild(node);
                }

                updateCommentCount(article, data.count);

                if (onSuccess) onSuccess();
            })
            .catch(err => {
                console.error('Post comment failed:', err);
                error.textContent = err.message || 'Could not post your comment. Please try again.';
            })
            .finally(() => {
                if (sendBtn) sendBtn.disabled = false;
                if (callback) callback();
            });
        }

        function renderComment(c, postId) {
            const item = document.createElement('div');
            item.className = 'comment-item' + (c.parent_id ? ' reply' : '');
            item.dataset.commentId = c.id;

            const replyCount = c.replies ? c.replies.length : 0;

            item.innerHTML = `
                <div class="comment-avatar">${escapeHtml(c.user.initial)}</div>
                <div class="comment-body-wrap">
                    <p class="comment-author">${escapeHtml(c.user.name)}</p>
                    <p class="comment-body-text">${escapeHtml(c.body)}</p>
                    <div class="comment-meta">
                        ${c.created_at}
                        <button class="reply-btn" data-comment-id="${c.id}" data-post-id="${postId}">Reply</button>
                        ${c.can_delete ? `<button class="delete-btn" data-comment-id="${c.id}">Delete</button>` : ''}
                    </div>

                    ${replyCount > 0 ? `
                        <button class="view-replies-btn" data-comment-id="${c.id}">
                            <i class="bi bi-arrow-return-right"></i>
                            View ${replyCount} ${replyCount === 1 ? 'reply' : 'replies'}
                        </button>
                    ` : ''}

                    <div class="comment-replies" style="display:none;"></div>
                </div>
            `;

            if (c.user.avatar_url) {
                const avatar = item.querySelector('.comment-avatar');
                const image = document.createElement('img');
                image.src = c.user.avatar_url;
                image.alt = c.user.name;
                image.width = 34;
                image.height = 34;
                avatar.replaceChildren(image);
            }

            const repliesArea = item.querySelector('.comment-replies');
            if (c.replies && c.replies.length) {
                c.replies.forEach(r => repliesArea.appendChild(renderComment(r, postId)));
            }

            const viewBtn = item.querySelector('.view-replies-btn');
            if (viewBtn) {
                viewBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const showing = repliesArea.style.display !== 'none';
                    if (showing) {
                        repliesArea.style.display = 'none';
                        viewBtn.innerHTML = `<i class="bi bi-arrow-return-right"></i> View ${replyCount} ${replyCount === 1 ? 'reply' : 'replies'}`;
                    } else {
                        repliesArea.style.display = 'block';
                        viewBtn.innerHTML = `<i class="bi bi-arrow-return-right"></i> Hide replies`;
                    }
                });
            }

            item.querySelector('.reply-btn').addEventListener('click', function (e) {
                e.preventDefault();
                showReplyForm(item, postId, c.id);
            });

            const del = item.querySelector('.delete-btn');
            if (del) {
                del.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (!confirm('Delete this comment?')) return;
                    deleteComment(c.id, item, postId);
                });
            }

            return item;
        }

        function showReplyForm(parentItem, postId, parentId) {
            let form = parentItem.querySelector('.reply-form');
            if (form) {
                form.classList.toggle('open');
                return;
            }

            form = document.createElement('form');
            form.className = 'reply-form open';
            form.dataset.postId = postId;
            form.innerHTML = `
                <div class="comment-input-wrap">
                    <input type="text" class="comment-input" placeholder="Write a reply..." maxlength="2000" autocomplete="off">
                    <button type="submit" class="comment-send-btn" title="Send" aria-label="Send">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            `;

            parentItem.querySelector('.comment-body-wrap').appendChild(form);
            form.querySelector('input').focus();

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const input = form.querySelector('input');
                const body = input.value.trim();
                if (!body) return;
                postComment(postId, body, parentId, form, null, function () {
                    form.remove();
                });
            });
        }

        function deleteComment(commentId, itemEl, postId) {
            fetch(`/comments/${commentId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(async r => {
                const data = await r.json();
                if (!r.ok) throw new Error(data.error || `Delete comment failed (${r.status})`);
                return data;
            })
            .then(data => {
                if (data.deleted) {
                    const article = itemEl.closest('article, .post');
                    itemEl.remove();
                    updateCommentCount(article, data.count);
                }
            })
            .catch(err => console.error('Delete failed:', err));
        }

        function updateCommentCount(article, count) {
            if (!article) return;
            const el = article.querySelector('.comment-count');
            if (el) el.textContent = count;
        }



        // ================================================================
        // IMAGE LIGHTBOX
        // ================================================================
        function openImageViewer(url) {
            document.getElementById('imageViewerOverlay')?.remove();

            const overlay = document.createElement('div');
            overlay.id = 'imageViewerOverlay';
            overlay.className = 'fixed inset-0 bg-black/95 z-[9999] flex items-center justify-center p-4 cursor-zoom-out';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-label', 'Image viewer');

            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Full-size image';
            img.className = 'max-w-full max-h-full object-contain rounded-lg select-none';

            const closeBtn = document.createElement('button');
            closeBtn.className = 'absolute top-4 right-4 w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 text-white text-xl flex items-center justify-center transition';
            closeBtn.innerHTML = '&times;';
            closeBtn.setAttribute('aria-label', 'Close viewer');

            overlay.appendChild(img);
            overlay.appendChild(closeBtn);
            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';

            function close() {
                overlay.remove();
                document.body.style.overflow = '';
                document.removeEventListener('keydown', onKey);
            }

            function onKey(e) {
                if (e.key === 'Escape') close();
            }

            overlay.addEventListener('click', close);
            closeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                close();
            });
            document.addEventListener('keydown', onKey);
        }



              // ================================================================
        // NOTIFICATIONS — bell, dropdown, count, mark-read
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper   = document.getElementById('notificationsWrapper');
            const btn       = document.getElementById('notificationsBtn');
            const dropdown  = document.getElementById('notificationsDropdown');
            const list      = document.getElementById('notificationsList');
            const badge     = document.getElementById('notificationsBadge');
            const markAll   = document.getElementById('markAllReadBtn');

            console.log('[Notifications] setup', { wrapper, btn, dropdown, list, badge, markAll });

            if (!btn || !dropdown || !list) {
                console.warn('[Notifications] missing elements, aborting');
                return;
            }

            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            // ---- Toggle dropdown ----
            btn.addEventListener('click', function (e) {
                e.preventDefault();       // ← fixes navigation issue
                e.stopPropagation();      // ← prevents document click closing it
                console.log('[Notifications] toggle clicked');
                dropdown.classList.toggle('hidden');
                if (!dropdown.classList.contains('hidden')) {
                    loadNotifications();
                }
            });

            // ---- Click outside closes dropdown ----
            document.addEventListener('click', function (e) {
                if (wrapper && !wrapper.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            // ---- Load notifications ----
            function loadNotifications() {
                list.innerHTML = '<p class="text-center text-gray-500 text-sm py-8">Loading…</p>';

                fetch("{{ route('notifications.dropdown') }}", {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    }
                })
                .then(r => {
                    if (!r.ok) throw new Error(`Notification request failed (${r.status})`);
                    return r.json();
                })
                .then(data => {
                    console.log('[Notifications] loaded', data);
                    updateBadge(data.unread_count);
                    renderNotifications(data.items);
                })
                .catch(err => {
                    console.error('[Notifications] load failed:', err);
                    list.innerHTML = '<p class="text-center text-red-500 text-sm py-8">Failed to load.</p>';
                });
            }

            // ---- Render items ----
            function renderNotifications(items) {
                if (!items || items.length === 0) {
                    list.innerHTML = '<p class="text-center text-gray-500 text-sm py-8">No notifications yet.</p>';
                    return;
                }

                list.innerHTML = '';

                items.forEach(item => {
                    const el = document.createElement('a');
                    el.href = item.url || '#';
                    el.className = `flex items-start gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-50 transition ${item.is_read ? 'opacity-70' : 'bg-purple-50/40'}`;
                    el.dataset.id = item.id;

                    const initial = (item.actor_name || '?')[0].toUpperCase();

                    el.innerHTML = `
                        <div class="w-9 h-9 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 text-sm">
                            ${initial}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900 leading-snug">${escapeHtml(item.message)}</p>
                            ${item.prayer_request ? `<p class="text-xs text-gray-600 mt-1 whitespace-pre-line">${escapeHtml(item.prayer_request)}</p>` : ''}
                            <p class="text-xs text-gray-500 mt-0.5">${item.created_at}</p>
                        </div>
                        ${!item.is_read ? '<span class="w-2 h-2 rounded-full bg-purple-700 flex-shrink-0 mt-2"></span>' : ''}
                    `;

                    el.addEventListener('click', function (e) {
                        e.preventDefault();
                        const targetUrl = item.url || '#';

                        if (item.is_read) {
                            window.location.href = targetUrl;
                            return;
                        }

                        fetch(`/notifications/${item.id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) throw new Error(`Mark notification read failed (${response.status})`);
                            window.location.href = targetUrl;
                        })
                        .catch(err => {
                            console.error('[Notifications] mark read failed:', err);
                            window.location.href = targetUrl;
                        });
                    });

                    list.appendChild(el);
                });
            }

                       function updateBadge(count) {
                const mobileBadge = document.getElementById('mobileNotificationsBadge');

                [badge, mobileBadge].forEach(b => {
                    if (!b) return;
                    if (count > 0) {
                        b.textContent = count > 99 ? '99+' : count;
                        b.style.display = 'inline-flex';
                    } else {
                        b.style.display = 'none';
                    }
                });
            }

            markAll?.addEventListener('click', function () {
                fetch("{{ route('notifications.readAll') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                })
                .then(r => {
                    if (!r.ok) throw new Error(`Mark all notifications read failed (${r.status})`);
                    return r.json();
                })
                .then(() => {
                    updateBadge(0);
                    list.querySelectorAll('[data-id]').forEach(el => {
                        el.classList.remove('bg-purple-50/40');
                        el.classList.add('opacity-70');
                    });
                })
                .catch(err => console.error('[Notifications] mark all read failed:', err));
            });

            function refreshCount() {
                fetch("{{ route('notifications.unread') }}", {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    }
                })
                .then(r => r.json())
                .then(data => updateBadge(data.count))
                .catch(err => console.error('[Notifications] unread count refresh failed:', err));
            }

            refreshCount();
            setInterval(refreshCount, 30000);
        });
        // ================================================================
        // MESSAGES — unread badge polling
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            const badge = document.getElementById('messagesBadge');
            if (!badge) return;

            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            function refreshMessageCount() {
                fetch("{{ route('messages.unread') }}", {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.count > 0) {
                        badge.textContent = data.count > 99 ? '99+' : data.count;
                        badge.style.display = 'inline-flex';
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(() => {});
            }

            refreshCount:
            refreshMessageCount();
            setInterval(refreshMessageCount, 30000);
        });


        // ================================================================
        // NAV SEARCH — autocomplete dropdown
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('navSearchInput');
            const dropdown = document.getElementById('navSearchDropdown');
            if (!input || !dropdown) return;

            const CSRF = document.querySelector('meta[name="csrf-token"]').content;
            let timeout;

            input.addEventListener('input', function () {
                clearTimeout(timeout);
                const q = input.value.trim();

                if (q.length < 2) {
                    dropdown.classList.add('hidden');
                    return;
                }

                timeout = setTimeout(() => {
                    fetch(`/api/search/autocomplete?q=${encodeURIComponent(q)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                        },
                    })
                    .then(r => r.json())
                    .then(data => {
                        renderSearchDropdown(data, q);
                    })
                    .catch(err => console.error('Search failed:', err));
                }, 250);
            });

            // Submit on Enter
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const q = input.value.trim();
                    if (q.length >= 2) {
                        window.location.href = `/search?q=${encodeURIComponent(q)}`;
                    }
                }
            });

            // Close on outside click
            document.addEventListener('click', function (e) {
                if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            function renderSearchDropdown(data, q) {
                const hasPeople = data.people && data.people.length > 0;
                const hasPosts = data.posts && data.posts.length > 0;

                if (!hasPeople && !hasPosts) {
                    dropdown.innerHTML = `
                        <div class="p-6 text-center text-sm text-gray-500">
                            No results for "${escapeHtml(q)}"
                        </div>
                    `;
                    dropdown.classList.remove('hidden');
                    return;
                }

                let html = '';

                if (hasPeople) {
                    html += `<div class="px-4 pt-3 pb-1 text-xs font-bold text-gray-500 uppercase">People</div>`;
                    data.people.forEach(p => {
                        html += `
                            <a href="${p.url}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 transition">
                                <div class="w-9 h-9 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden text-sm">
                                    ${p.avatar_url ? `<img src="${p.avatar_url}" class="w-full h-full object-cover">` : p.initial}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-gray-900 truncate">${escapeHtml(p.name)}</p>
                                    <p class="text-xs text-gray-500 truncate">${escapeHtml(p.university || '')}</p>
                                </div>
                            </a>
                        `;
                    });
                }

                if (hasPosts) {
                    html += `<div class="px-4 pt-3 pb-1 text-xs font-bold text-gray-500 uppercase border-t border-gray-100">Posts</div>`;
                    data.posts.forEach(p => {
                        html += `
                            <a href="/search/posts?q=${encodeURIComponent(q)}" class="block px-4 py-2 hover:bg-gray-50 transition">
                                <p class="text-sm text-gray-900 line-clamp-2">${escapeHtml(p.body)}</p>
                                <p class="text-xs text-gray-500 mt-0.5">by ${escapeHtml(p.author)}</p>
                            </a>
                        `;
                    });
                }

                html += `
                    <a href="/search?q=${encodeURIComponent(q)}"
                       class="block text-center px-4 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50 border-t border-gray-100">
                        See all results for "${escapeHtml(q)}" →
                    </a>
                `;

                dropdown.innerHTML = html;
                dropdown.classList.remove('hidden');
            }

            function escapeHtml(s) {
                const d = document.createElement('div');
                d.textContent = s || '';
                return d.innerHTML;
            }
        });


        // ================================================================
        // POST MENU — dropdown, save, hide, report, copy, delete
        // ================================================================
        document.addEventListener('DOMContentLoaded', function () {
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            // Close any open menu when clicking outside
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.post-menu-btn') && !e.target.closest('.post-menu-dropdown')) {
                    document.querySelectorAll('.post-menu-dropdown').forEach(el => el.classList.add('hidden'));
                }
            });

            // Load save status for each post on page
            document.querySelectorAll('.post-menu-dropdown[data-post-id]').forEach(function (menu) {
                const postId = menu.dataset.postId;
                const isMine = menu.dataset.isMine === 'true';
                if (isMine) return;

                fetch(`/posts/${postId}/save-status`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.saved) {
                        const icon = menu.querySelector('.post-save-icon');
                        const label = menu.querySelector('.post-save-label');
                        if (icon) icon.className = 'bi bi-bookmark-fill text-purple-700 post-save-icon w-4';
                        if (label) label.textContent = 'Saved';
                    }
                })
                .catch(() => {});
            });
        });

        // ---- Toggle post menu dropdown ----
        function togglePostMenu(btn) {
            const menu = btn.nextElementSibling;
            const isHidden = menu.classList.contains('hidden');

            // Close all others first
            document.querySelectorAll('.post-menu-dropdown').forEach(el => el.classList.add('hidden'));

            if (isHidden) {
                menu.classList.remove('hidden');
            }
        }

        // ---- Save post ----
        function toggleSavePost(postId, btn) {
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            fetch(`/posts/${postId}/save`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
            })
            .then(r => r.json())
            .then(data => {
                const menu = btn.closest('.post-menu-dropdown');
                const icon = menu.querySelector('.post-save-icon');
                const label = menu.querySelector('.post-save-label');

                if (data.saved) {
                    icon.className = 'bi bi-bookmark-fill text-purple-700 post-save-icon w-4';
                    label.textContent = 'Saved';
                    showToast('Post saved');
                } else {
                    icon.className = 'bi bi-bookmark post-save-icon w-4';
                    label.textContent = 'Save post';
                    showToast('Removed from saved');
                }
                menu.classList.add('hidden');
            })
            .catch(err => console.error('Save failed:', err));
        }

        // ---- Hide post ----
        function toggleHidePost(postId, btn) {
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;
            const menu = btn.closest('.post-menu-dropdown');
            const article = btn.closest('article, .post');

            fetch(`/posts/${postId}/hide`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
            })
            .then(r => r.json())
            .then(data => {
                menu.classList.add('hidden');
                if (data.hidden) {
                    showToast('Post hidden from your feed');
                    // Fade out the post
                    article.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    article.style.opacity = '0';
                    article.style.transform = 'scale(0.95)';
                    setTimeout(() => article.remove(), 400);
                } else {
                    showToast('Post unhidden');
                }
            })
            .catch(err => console.error('Hide failed:', err));
        }

        // ---- Copy link ----
        function copyPostLink(postId) {
            const url = `${window.location.origin}/posts/${postId}`;
            navigator.clipboard.writeText(url).then(() => {
                showToast('Link copied');
                document.querySelectorAll('.post-menu-dropdown').forEach(el => el.classList.add('hidden'));
            });
        }

        // ---- Report modal ----
        function openReportModal(postId) {
            document.getElementById('reportPostId').value = postId;
            document.getElementById('reportReason').value = '';
            document.getElementById('reportDetails').value = '';
            document.getElementById('reportError').classList.add('hidden');
            document.getElementById('reportModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            document.querySelectorAll('.post-menu-dropdown').forEach(el => el.classList.add('hidden'));
        }

        function closeReportModal() {
            document.getElementById('reportModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const reportForm = document.getElementById('reportForm');
            if (!reportForm) return;

            const CSRF = document.querySelector('meta[name="csrf-token"]').content;
            const errorBox = document.getElementById('reportError');

            reportForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const postId = document.getElementById('reportPostId').value;
                const reason = document.getElementById('reportReason').value;
                const details = document.getElementById('reportDetails').value.trim();

                if (!reason) {
                    errorBox.textContent = 'Please select a reason.';
                    errorBox.classList.remove('hidden');
                    return;
                }

                const submitBtn = document.getElementById('reportSubmitBtn');
                submitBtn.disabled = true;
                errorBox.classList.add('hidden');

                fetch(`/posts/${postId}/report`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify({ reason, details }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        closeReportModal();
                        showToast(data.message || 'Report submitted');
                    } else {
                        errorBox.textContent = data.error || 'Something went wrong.';
                        errorBox.classList.remove('hidden');
                    }
                })
                .catch(err => {
                    console.error('Report failed:', err);
                    errorBox.textContent = 'Something went wrong.';
                    errorBox.classList.remove('hidden');
                })
                .finally(() => submitBtn.disabled = false);
            });
        });

        // ---- Delete post ----
        function deletePost(postId) {
            if (!confirm('Delete this post? This cannot be undone from your feed.')) return;

            const CSRF = document.querySelector('meta[name="csrf-token"]').content;

            fetch(`/posts/${postId}/delete`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('Post deleted');
                    const article = document.querySelector(`article[data-post-id="${postId}"]`);
                    if (article) article.remove();
                } else {
                    showToast(data.error || 'Could not delete');
                }
            })
            .catch(err => console.error('Delete failed:', err));
        }

        // ---- Toast helper ----
        function showToast(message) {
            const toast = document.getElementById('globalToast');
            if (!toast) return;

            toast.textContent = message;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2500);
        }

        function showInfoToast(message) {
            showToast(message);
        }

    </script>
        @stack('scripts')
</body>
</html>
