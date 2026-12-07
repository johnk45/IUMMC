<x-app-layout>
<div class="bg-[#f4f6f8] min-h-screen pb-2 pt-[110px] sm:pt-[72px]">
<div class="max-w-[1200px] mx-auto px-2 sm:px-4 mt-4">
<div class="bg-white rounded-xl shadow-sm overflow-hidden flex" style="height:calc(100vh-140px);">

{{-- Left: Conversation list (desktop) --}}
<aside class="w-72 border-r border-gray-100 flex-col hidden md:flex">
<div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">

<h2 class="font-bold text-gray-900">Messages</h2>
<a href="{{ route('messages.index') }}" class="text-gray-500 hover:text-purple-700" title="Inbox">
<i class="bi bi-inbox"></i>
</a>
</div>

<div class="flex-1 overflow-y-auto">
@foreach ($conversations as $conv)
   @php
$convOther = $conv->otherUser($user);
$convAvatar = $convOther?->profile?->profile_photo;
 $convInitial = strtoupper(substr($convOther?->full_name ?? $convOther?->name ?? '?', 0, 1));
                                $isActive = $conv->id === $conversation->id;
                            @endphp
                            <a href="{{ route('messages.show', $conv) }}"
                               class="flex items-center gap-3 px-3 py-3 hover:bg-gray-50 transition border-b border-gray-50
                                      {{ $isActive ? 'bg-purple-50 border-l-4 border-l-purple-700' : '' }}">
                                <div class="w-10 h-10 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                                    @if ($convAvatar)
                                        <img src="{{ Storage::disk('public')->url($convAvatar) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ $convInitial }}
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm truncate">{{ $convOther?->full_name ?? $convOther?->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">
                                        {{ $conv->latestMessage?->body ?? 'No messages yet' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </aside>

                {{-- RIGHT: Thread --}}
                <div class="flex-1 flex flex-col min-w-0">

                    {{-- Header --}}
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
                        <a href="{{ route('messages.index') }}" class="md:hidden text-gray-500 hover:text-purple-700">
                            <i class="bi bi-arrow-left text-lg"></i>
                        </a>

                        <a href="{{ route('profile.show', $other) }}" class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                                @if ($other?->profile?->profile_photo)
                                    <img src="{{ Storage::disk('public')->url($other->profile->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($other?->full_name ?? $other?->name ?? '?', 0, 1)) }}
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-gray-900 truncate">{{ $other?->full_name ?? $other?->name }}</p>
                                <p class="text-xs text-gray-500">{{ $other?->activity_status ?? 'Offline' }}</p>
                            </div>
                        </a>
                    </div>

                    {{-- Messages --}}
                    <div id="messagesContainer" class="flex-1 overflow-y-auto px-4 py-4 space-y-2 bg-gray-50/50">
                        @forelse ($messages as $m)
                            @php
                                $isMine = $m->sender_id === $user->id;
                                $senderAvatar = $m->sender->profile?->profile_photo;
                            @endphp
                            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} gap-2" data-message-id="{{ $m->id }}">
                                @if (!$isMine)
                                    <div class="w-8 h-8 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden mt-1">
                                        @if ($senderAvatar)
                                            <img src="{{ Storage::disk('public')->url($senderAvatar) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($m->sender->full_name ?? $m->sender->name, 0, 1)) }}
                                        @endif
                                    </div>
                                @endif

                                <div class="max-w-[75%] {{ $isMine ? 'bg-purple-700 text-white' : 'bg-white text-gray-900' }} rounded-2xl px-4 py-2 shadow-sm">
                                    <p class="text-sm whitespace-pre-line break-words">{{ $m->body }}</p>
                                    <p class="text-[10px] mt-1 {{ $isMine ? 'text-purple-200' : 'text-gray-400' }}">
                                        {{ $m->created_at->format('g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <p class="text-gray-500 text-sm">No messages yet. Say hello! 👋</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Composer --}}
                    <div class="px-4 py-3 border-t border-gray-100 bg-white">
                        <form id="messageForm" class="flex items-center gap-2">
                            @csrf
                            <input type="text"
                                   id="messageInput"
                                   name="body"
                                   placeholder="Type a message..."
                                   maxlength="5000"
                                   autocomplete="off"
                                   class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <button type="submit"
                                    id="sendBtn"
                                    class="w-10 h-10 rounded-full bg-purple-700 hover:bg-purple-800 text-white flex items-center justify-center transition disabled:opacity-50"
                                    aria-label="Send">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const conversationId = {{ $conversation->id }};
            const CSRF = document.querySelector('meta[name="csrf-token"]').content;
            const messagesContainer = document.getElementById('messagesContainer');
            const form = document.getElementById('messageForm');
            const input = document.getElementById('messageInput');
            const sendBtn = document.getElementById('sendBtn');

            // ---------------------------------------------------------
            // Auto-scroll to bottom on load
            // ---------------------------------------------------------
            function scrollToBottom() {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
            scrollToBottom();

            // ---------------------------------------------------------
            // Send message
            // ---------------------------------------------------------
            form?.addEventListener('submit', function (e) {
                e.preventDefault();
                const body = input.value.trim();
                if (!body) return;

                sendBtn.disabled = true;
                input.value = '';

                fetch(`/messages/${conversationId}/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify({ body }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.message) {
                        appendMessage(data.message);
                        scrollToBottom();
                    } else {
                        alert(data.error || 'Could not send message.');
                        input.value = body;
                    }
                })
                .catch(err => {
                    console.error('Send failed:', err);
                    alert('Something went wrong.');
                    input.value = body;
                })
                .finally(() => sendBtn.disabled = false);
            });

            // ---------------------------------------------------------
            // Append a message to the thread
            // ---------------------------------------------------------
            function appendMessage(m) {
                const wrap = document.createElement('div');
                wrap.className = `flex ${m.is_mine ? 'justify-end' : 'justify-start'} gap-2`;
                wrap.dataset.messageId = m.id;

                const avatarHtml = !m.is_mine
                    ? `<div class="w-8 h-8 rounded-full bg-purple-700 text-white flex items-center justify-center font-bold flex-shrink-0 overflow-hidden mt-1">
                         ${m.sender.avatar_url
                            ? `<img src="${m.sender.avatar_url}" class="w-full h-full object-cover">`
                            : m.sender.initial}
                       </div>`
                    : '';

                wrap.innerHTML = `
                    ${avatarHtml}
                    <div class="max-w-[75%] ${m.is_mine ? 'bg-purple-700 text-white' : 'bg-white text-gray-900'} rounded-2xl px-4 py-2 shadow-sm">
                        <p class="text-sm whitespace-pre-line break-words">${escapeHtml(m.body)}</p>
                        <p class="text-[10px] mt-1 ${m.is_mine ? 'text-purple-200' : 'text-gray-400'}">${m.created_at}</p>
                    </div>
                `;

                messagesContainer.appendChild(wrap);
            }

            function escapeHtml(s) {
                const d = document.createElement('div');
                d.textContent = s || '';
                return d.innerHTML;
            }

            // ---------------------------------------------------------
            // Poll for new messages every 4 seconds
            // ---------------------------------------------------------
            let lastMessageId = {{ $messages->last()?->id ?? 0 }};

            setInterval(function () {
                fetch(`/messages/${conversationId}/new?since=${lastMessageId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.messages || data.messages.length === 0) return;

                    const wasAtBottom = messagesContainer.scrollHeight - messagesContainer.scrollTop <= messagesContainer.clientHeight + 100;

                    data.messages.forEach(m => {
                        appendMessage(m);
                        lastMessageId = Math.max(lastMessageId, m.id);
                    });

                    if (wasAtBottom) scrollToBottom();
                })
                .catch(() => {});
            }, 4000);
        })();
    </script>
</x-app-layout>
