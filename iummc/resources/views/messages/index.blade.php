<x-app-layout>
    <style>
        .messages-page {
            min-height: 100vh;
            padding: 112px 20px 56px;
            color: #211b31;
            background:
                radial-gradient(ellipse at 7% 13%, rgba(230, 221, 255, .48), transparent 34%),
                radial-gradient(ellipse at 94% 46%, rgba(219, 233, 255, .48), transparent 32%),
                #f7f6fb;
        }

        .messages-container {
            width: min(1240px, 100%);
            margin: 0 auto;
        }

        .messages-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin: 0 2px 22px;
        }

        .messages-eyebrow {
            display: block;
            margin-bottom: 7px;
            color: #7957c7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .17em;
            text-transform: uppercase;
        }

        .messages-title {
            margin: 0;
            color: #211b31;
            font-size: clamp(29px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.05;
        }

        .messages-subtitle {
            margin: 8px 0 0;
            color: #817b8e;
            font-size: 14px;
        }

        .new-message-button {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 19px;
            border: 0;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, #7955d5, #5e39bb);
            box-shadow: 0 9px 22px rgba(104, 68, 190, .24);
            font-size: 13px;
            font-weight: 700;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .new-message-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(104, 68, 190, .31);
        }

        .messages-workspace {
            display: grid;
            min-height: 660px;
            grid-template-columns: minmax(310px, 370px) minmax(0, 1fr);
            overflow: hidden;
            border: 1px solid rgba(226, 222, 236, .9);
            border-radius: 25px;
            background: rgba(255, 255, 255, .9);
            box-shadow: 0 22px 65px rgba(47, 34, 82, .09), 0 2px 9px rgba(47, 34, 82, .04);
            backdrop-filter: blur(18px);
        }

        .inbox-panel {
            display: flex;
            min-width: 0;
            flex-direction: column;
            border-right: 1px solid #eeeaf4;
            background: rgba(255, 255, 255, .96);
        }

        .inbox-header {
            padding: 25px 22px 18px;
        }

        .inbox-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .inbox-title {
            margin: 0;
            color: #28213a;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .inbox-count {
            display: inline-flex;
            min-width: 27px;
            height: 27px;
            align-items: center;
            justify-content: center;
            padding: 0 8px;
            border-radius: 99px;
            color: #6843bd;
            background: #f1ebff;
            font-size: 11px;
            font-weight: 800;
        }

        .conversation-search-wrap {
            position: relative;
        }

        .conversation-search-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            color: #9690a3;
            font-size: 14px;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .conversation-search {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 39px;
            border: 1px solid #eeebf3;
            border-radius: 13px;
            outline: none;
            color: #302a3e;
            background: #f8f7fa;
            font-size: 12px;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .conversation-search:focus {
            border-color: #b8a4eb;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(121, 85, 213, .1);
        }

        .inbox-caption {
            margin: 20px 22px 8px;
            color: #a09aaa;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .conversation-list {
            max-height: 510px;
            overflow-y: auto;
            padding: 0 10px 14px;
            scrollbar-color: #d8d2e2 transparent;
            scrollbar-width: thin;
        }

        .conversation-row {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 0;
            padding: 13px 12px;
            border: 1px solid transparent;
            border-radius: 16px;
            color: inherit;
            text-decoration: none;
            transition: border-color .18s ease, background .18s ease, transform .18s ease;
        }

        .conversation-row:hover {
            border-color: #eee8fa;
            background: #faf8ff;
            transform: translateX(2px);
        }

        .conversation-row.is-unread {
            background: #f8f5ff;
        }

        .conversation-avatar {
            display: grid;
            width: 49px;
            height: 49px;
            flex: 0 0 49px;
            place-items: center;
            overflow: hidden;
            border: 2px solid #fff;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(145deg, #b69af3, #7550ce);
            box-shadow: 0 3px 10px rgba(88, 63, 146, .18);
            font-size: 17px;
            font-weight: 800;
        }

        .conversation-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .conversation-copy {
            min-width: 0;
            flex: 1;
        }

        .conversation-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 5px;
        }

        .conversation-name {
            overflow: hidden;
            color: #302a3e;
            font-size: 12px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-time {
            flex: 0 0 auto;
            color: #9b95a5;
            font-size: 10px;
        }

        .conversation-preview {
            display: block;
            overflow: hidden;
            color: #8b8596;
            font-size: 11px;
            line-height: 1.45;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-row.is-unread .conversation-name,
        .conversation-row.is-unread .conversation-preview {
            color: #44345f;
            font-weight: 700;
        }

        .unread-indicator {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            border-radius: 50%;
            background: #8058d5;
            box-shadow: 0 0 0 4px #eee7ff;
        }

        .empty-inbox {
            padding: 54px 20px;
            color: #8a8495;
            text-align: center;
        }

        .empty-inbox-icon {
            display: grid;
            width: 62px;
            height: 62px;
            place-items: center;
            margin: 0 auto 17px;
            border-radius: 20px;
            color: #8058d5;
            background: #f2edff;
            font-size: 25px;
        }

        .empty-inbox h3 {
            margin: 0 0 6px;
            color: #39324a;
            font-size: 14px;
            font-weight: 800;
        }

        .empty-inbox p {
            max-width: 245px;
            margin: 0 auto;
            font-size: 11px;
            line-height: 1.65;
        }

        .conversation-empty-state {
            display: none;
            padding: 34px 20px;
            color: #8b8596;
            font-size: 12px;
            text-align: center;
        }

        .welcome-panel {
            position: relative;
            display: flex;
            min-width: 0;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 42px;
            background:
                radial-gradient(ellipse at 53% 39%, rgba(244, 239, 255, .95), transparent 40%),
                linear-gradient(145deg, #fff 7%, #fbfaff 58%, #f5f4ff);
            text-align: center;
        }

        .welcome-panel::before,
        .welcome-panel::after {
            position: absolute;
            width: 190px;
            height: 190px;
            border: 1px solid rgba(157, 130, 220, .13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .welcome-panel::before {
            top: -103px;
            right: -74px;
        }

        .welcome-panel::after {
            bottom: -133px;
            left: -80px;
            width: 250px;
            height: 250px;
        }

        .messenger-art {
            position: relative;
            display: grid;
            width: 210px;
            height: 194px;
            place-items: center;
            margin: 0 auto 26px;
        }

        .art-orbit {
            position: absolute;
            width: 175px;
            height: 175px;
            border: 1px solid rgba(139, 111, 201, .16);
            border-radius: 50%;
        }

        .art-orbit::before,
        .art-orbit::after {
            position: absolute;
            border-radius: 50%;
            background: #bba5f0;
            content: "";
        }

        .art-orbit::before {
            top: 18px;
            right: 10px;
            width: 8px;
            height: 8px;
        }

        .art-orbit::after {
            bottom: 14px;
            left: 6px;
            width: 6px;
            height: 6px;
            background: #8bc8c1;
        }

        .art-bubble {
            position: absolute;
            display: grid;
            width: 120px;
            height: 96px;
            place-items: center;
            border-radius: 30px 30px 30px 9px;
            color: #fff;
            background: linear-gradient(145deg, #a78ae9, #6e49c2);
            box-shadow: 0 18px 32px rgba(105, 74, 179, .28);
            font-size: 39px;
            transform: rotate(-7deg);
        }

        .art-bubble::after {
            position: absolute;
            right: 15px;
            bottom: 13px;
            width: 34px;
            height: 7px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .32);
            box-shadow: -43px 0 0 rgba(255, 255, 255, .32);
            content: "";
        }

        .art-sparkle {
            position: absolute;
            top: 24px;
            right: 18px;
            color: #e6b95f;
            font-size: 25px;
            filter: drop-shadow(0 4px 8px rgba(230, 185, 95, .2));
        }

        .art-dot {
            position: absolute;
            bottom: 30px;
            left: 13px;
            width: 32px;
            height: 32px;
            border: 5px solid #fff;
            border-radius: 50%;
            background: #80c8bc;
            box-shadow: 0 5px 12px rgba(69, 138, 128, .2);
        }

        .welcome-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 12px;
            color: #7754c4;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .welcome-title {
            max-width: 420px;
            margin: 0;
            color: #29223b;
            font-size: clamp(24px, 3.4vw, 34px);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.15;
        }

        .welcome-copy {
            max-width: 385px;
            margin: 13px 0 22px;
            color: #827c8f;
            font-size: 13px;
            line-height: 1.75;
        }

        .welcome-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            border: 1px solid #e7def8;
            border-radius: 12px;
            color: #6744b5;
            background: rgba(255, 255, 255, .8);
            font-size: 12px;
            font-weight: 750;
            transition: background .18s ease, transform .18s ease;
        }

        .welcome-action:hover {
            transform: translateY(-1px);
            background: #f4efff;
        }

        .message-modal-backdrop {
            background: rgba(23, 17, 37, .52);
            backdrop-filter: blur(5px);
        }

        .message-modal {
            border: 1px solid rgba(255, 255, 255, .75);
            border-radius: 22px;
            box-shadow: 0 28px 80px rgba(23, 17, 37, .28);
        }

        .message-modal-header {
            padding: 21px 23px 18px;
            border-bottom: 1px solid #f0edf4;
        }

        .message-modal-search {
            width: 100%;
            height: 44px;
            padding: 0 15px;
            border: 1px solid #eae6ef;
            border-radius: 12px;
            outline: none;
            font-size: 13px;
        }

        .message-modal-search:focus {
            border-color: #b8a4eb;
            box-shadow: 0 0 0 3px rgba(121, 85, 213, .1);
        }

        @media (max-width: 760px) {
            .messages-page {
                padding: 102px 13px 32px;
            }

            .messages-heading {
                align-items: center;
                margin-bottom: 17px;
            }

            .messages-subtitle {
                max-width: 230px;
                font-size: 12px;
            }

            .new-message-button {
                min-height: 42px;
                padding: 0 13px;
                border-radius: 12px;
                font-size: 12px;
            }

            .messages-workspace {
                min-height: 0;
                grid-template-columns: minmax(0, 1fr);
                border-radius: 20px;
            }

            .inbox-panel {
                border-right: 0;
            }

            .inbox-header {
                padding: 20px 18px 14px;
            }

            .inbox-caption {
                margin-left: 18px;
            }

            .conversation-list {
                max-height: 420px;
                padding-right: 9px;
                padding-left: 9px;
            }

            .welcome-panel {
                min-height: 390px;
                padding: 32px 22px;
                border-top: 1px solid #eeeaf4;
            }

            .messenger-art {
                transform: scale(.85);
                margin-top: -8px;
                margin-bottom: 7px;
            }
        }

        @media (max-width: 420px) {
            .messages-heading {
                align-items: flex-start;
            }

            .messages-subtitle {
                max-width: 180px;
            }

            .new-message-button {
                gap: 6px;
                padding: 0 11px;
            }
        }
    </style>

    <main class="messages-page">
        <div class="messages-container">
            <header class="messages-heading">
                <div>
                    <span class="messages-eyebrow">Stay connected</span>
                    <h1 class="messages-title">Messages</h1>
                    <p class="messages-subtitle">Good conversations bring our community closer.</p>
                </div>
                <button type="button" onclick="openNewChatModal()" class="new-message-button">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>New message</span>
                </button>
            </header>

            <section class="messages-workspace" aria-label="Messages inbox">
                <aside class="inbox-panel">
                    <div class="inbox-header">
                        <div class="inbox-title-row">
                            <h2 class="inbox-title">Your inbox</h2>
                            <span class="inbox-count" aria-label="{{ $conversations->count() }} conversations">{{ $conversations->count() }}</span>
                        </div>
                        <label class="conversation-search-wrap">
                            <i class="bi bi-search conversation-search-icon" aria-hidden="true"></i>
                            <input type="search"
                                   id="conversationSearch"
                                   class="conversation-search"
                                   placeholder="Search conversations"
                                   aria-label="Search conversations">
                        </label>
                    </div>

                    <p class="inbox-caption">Recent conversations</p>
                    <div id="conversationList" class="conversation-list">
                        @forelse ($conversations as $conv)
                            @php
                                $other = $conv->otherUser($user);
                                $avatar = $other?->profile?->profile_photo;
                                $name = $other?->full_name ?? $other?->name ?? 'Unknown';
                                $initial = strtoupper(substr($name, 0, 1));
                                $lastMsg = $conv->latestMessage;
                                $isUnread = $lastMsg && $lastMsg->sender_id !== $user->id && $lastMsg->read_at === null;
                                $preview = $lastMsg
                                    ? (($lastMsg->sender_id === $user->id ? 'You: ' : '') . $lastMsg->body)
                                    : 'No messages yet — say hello!';
                            @endphp

                            <a href="{{ route('messages.show', $conv) }}"
                               class="conversation-row {{ $isUnread ? 'is-unread' : '' }}"
                               data-search="{{ strtolower($name . ' ' . $preview) }}">
                                <div class="conversation-avatar">
                                    @if ($avatar)
                                        <img src="{{ Storage::disk('public')->url($avatar) }}" alt="{{ $name }}">
                                    @else
                                        {{ $initial }}
                                    @endif
                                </div>
                                <div class="conversation-copy">
                                    <div class="conversation-topline">
                                        <span class="conversation-name">{{ $name }}</span>
                                        @if ($conv->last_message_at)
                                            <time class="conversation-time" datetime="{{ $conv->last_message_at->toIso8601String() }}">
                                                {{ $conv->last_message_at->diffForHumans(null, true, true) }}
                                            </time>
                                        @endif
                                    </div>
                                    <span class="conversation-preview">{{ $preview }}</span>
                                </div>
                                @if ($isUnread)
                                    <span class="unread-indicator" aria-label="Unread message"></span>
                                @endif
                            </a>
                        @empty
                            <div class="empty-inbox">
                                <span class="empty-inbox-icon"><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
                                <h3>Your conversations start here</h3>
                                <p>Reach out to someone in your community and start a meaningful conversation.</p>
                            </div>
                        @endforelse
                        <p id="conversationEmptyState" class="conversation-empty-state">No conversations match your search.</p>
                    </div>
                </aside>

                <div class="welcome-panel">
                    <div class="messenger-art" aria-hidden="true">
                        <span class="art-orbit"></span>
                        <span class="art-bubble"><i class="bi bi-chat-heart-fill"></i></span>
                        <i class="bi bi-stars art-sparkle"></i>
                        <span class="art-dot"></span>
                    </div>
                    <span class="welcome-kicker"><i class="bi bi-stars" aria-hidden="true"></i> A little closer, together</span>
                    <h2 class="welcome-title">Make room for a good conversation.</h2>
                    <p class="welcome-copy">Choose a conversation to pick up where you left off, or start a new one with someone in the IUMMC community.</p>
                    <button type="button" onclick="openNewChatModal()" class="welcome-action">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i>
                        Start a conversation
                    </button>
                </div>
            </section>
        </div>
    </main>

    <div id="newChatModal" class="hidden fixed inset-0 z-[9999]" aria-hidden="true">
        <div class="message-modal-backdrop absolute inset-0" onclick="closeNewChatModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <section class="message-modal bg-white w-full max-w-md overflow-hidden"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="newChatTitle">
                <div class="message-modal-header flex items-center justify-between">
                    <div>
                        <span class="messages-eyebrow !mb-1">Start connecting</span>
                        <h2 id="newChatTitle" class="font-bold text-gray-900 text-lg">New message</h2>
                    </div>
                    <button type="button"
                            onclick="closeNewChatModal()"
                            aria-label="Close new message dialog"
                            class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="p-4">
                    <input type="search"
                           id="userSearchInput"
                           class="message-modal-search"
                           placeholder="Search people by name..."
                           aria-label="Search people">
                </div>
                <div id="userSearchResults" class="max-h-80 overflow-y-auto divide-y divide-gray-100" aria-live="polite">
                    <p class="text-center text-gray-500 text-sm py-8">Start typing to find someone.</p>
                </div>
            </section>
        </div>
    </div>

    <script>
        const conversationSearch = document.getElementById('conversationSearch');
        const conversationRows = [...document.querySelectorAll('.conversation-row')];
        const conversationEmptyState = document.getElementById('conversationEmptyState');

        conversationSearch?.addEventListener('input', function (event) {
            const term = event.target.value.toLowerCase().trim();
            let visibleCount = 0;

            conversationRows.forEach(row => {
                const matches = (row.dataset.search || '').includes(term);
                row.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            if (conversationEmptyState) {
                conversationEmptyState.style.display = conversationRows.length > 0 && visibleCount === 0 ? 'block' : 'none';
            }
        });

        function openNewChatModal() {
            const modal = document.getElementById('newChatModal');
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            setTimeout(() => document.getElementById('userSearchInput')?.focus(), 50);
        }

        function closeNewChatModal() {
            const modal = document.getElementById('newChatModal');
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            document.getElementById('userSearchInput').value = '';
            document.getElementById('userSearchResults').innerHTML = '<p class="text-center text-gray-500 text-sm py-8">Start typing to find someone.</p>';
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !document.getElementById('newChatModal').classList.contains('hidden')) {
                closeNewChatModal();
            }
        });

        let searchTimeout;
        document.getElementById('userSearchInput')?.addEventListener('input', function (event) {
            clearTimeout(searchTimeout);
            const term = event.target.value.trim();
            const container = document.getElementById('userSearchResults');

            if (term.length < 2) {
                container.innerHTML = '<p class="text-center text-gray-500 text-sm py-8">Type at least 2 characters to search.</p>';
                return;
            }

            container.innerHTML = '<p class="text-center text-gray-500 text-sm py-8"><i class="bi bi-arrow-repeat animate-spin mr-2"></i>Searching people...</p>';
            searchTimeout = setTimeout(() => {
                fetch(`/api/users/search?q=${encodeURIComponent(term)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                })
                .then(response => {
                    if (!response.ok) throw new Error(`Search request failed (${response.status})`);
                    return response.json();
                })
                .then(data => {
                    container.replaceChildren();
                    if (!data.users || data.users.length === 0) {
                        container.innerHTML = '<p class="text-center text-gray-500 text-sm py-8">No people found. Try another name.</p>';
                        return;
                    }

                    data.users.forEach(person => {
                        const row = document.createElement('button');
                        row.type = 'button';
                        row.className = 'w-full flex items-center gap-3 px-5 py-3 hover:bg-purple-50/60 transition text-left';

                        const avatar = document.createElement('span');
                        avatar.className = 'conversation-avatar !w-11 !h-11 !basis-11 !text-sm';
                        if (person.avatar_url) {
                            const image = document.createElement('img');
                            image.src = person.avatar_url;
                            image.alt = '';
                            avatar.appendChild(image);
                        } else {
                            avatar.textContent = person.initial || '?';
                        }

                        const details = document.createElement('span');
                        details.className = 'flex-1 min-w-0';
                        const name = document.createElement('span');
                        name.className = 'block truncate text-sm font-semibold text-gray-900';
                        name.textContent = person.name;
                        const university = document.createElement('span');
                        university.className = 'block truncate text-xs text-gray-500 mt-0.5';
                        university.textContent = person.university || 'IUMMC community';
                        details.append(name, university);

                        const arrow = document.createElement('i');
                        arrow.className = 'bi bi-arrow-up-right text-purple-500';
                        arrow.setAttribute('aria-hidden', 'true');
                        row.append(avatar, details, arrow);
                        row.addEventListener('click', () => startChat(person.id));
                        container.appendChild(row);
                    });
                })
                .catch(error => {
                    console.error('User search failed:', error);
                    container.innerHTML = '<p class="text-center text-red-600 text-sm py-8">Could not search people right now. Please try again.</p>';
                });
            }, 250);
        });

        function startChat(userId) {
            fetch(`/messages/start/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                if (!response.ok) throw new Error(`Could not start conversation (${response.status})`);
                return response.json();
            })
            .then(data => {
                if (data.url) {
                    window.location.href = data.url;
                    return;
                }

                throw new Error(data.error || 'Could not start conversation.');
            })
            .catch(error => {
                console.error('Start chat failed:', error);
                alert(error.message || 'Something went wrong.');
            });
        }
    </script>
</x-app-layout>
