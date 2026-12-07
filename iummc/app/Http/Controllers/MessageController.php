<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Inbox — list all conversations.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->forUser($user->id)
            ->recent()
            ->with([
                'userOne.profile',
                'userTwo.profile',
                'latestMessage',
            ])
            ->get();

        return view('messages.index', [
            'conversations' => $conversations,
            'user'          => $user,
        ]);
    }

    /**
     * Show one conversation thread.
     */
    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();

        if (! $conversation->hasParticipant($user)) {
            abort(403);
        }

        $conversation->load(['userOne.profile', 'userTwo.profile']);

        $messages = $conversation->messages()
            ->with('sender.profile')
            ->orderBy('created_at')
            ->take(100)
            ->get();

        // Mark messages from the other user as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Load all conversations for the sidebar
        $conversations = Conversation::query()
            ->forUser($user->id)
            ->recent()
            ->with(['userOne.profile', 'userTwo.profile', 'latestMessage'])
            ->get();

        return view('messages.show', [
            'conversation'  => $conversation,
            'messages'      => $messages,
            'conversations' => $conversations,
            'user'          => $user,
            'other'         => $conversation->otherUser($user),
        ]);
    }

    /**
     * Send a new message in a conversation.
     */
    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();

        if (! $conversation->hasParticipant($user)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = DB::transaction(function () use ($conversation, $user, $validated) {
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $user->id,
                'body'            => $validated['body'],
            ]);

            $conversation->update([
                'last_message_id' => $message->id,
                'last_message_at' => $message->created_at,
            ]);

            return $message;
        });

        $message->load('sender.profile');

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($message, $user),
        ], 201);
    }

    /**
     * Start (or reopen) a conversation with a user.
     */
    public function start(Request $request, User $user): JsonResponse
    {
        $me = $request->user();

        if ($me->id === $user->id) {
            return response()->json(['error' => 'Cannot message yourself'], 422);
        }

        $conversation = Conversation::between($me->id, $user->id);

        return response()->json([
            'success'         => true,
            'conversation_id' => $conversation->id,
            'url'             => route('messages.show', $conversation),
        ]);
    }

    /**
     * Fetch new messages since a given message ID (for polling).
     */
    public function newMessages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();

        if (! $conversation->hasParticipant($user)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $sinceId = (int) $request->query('since', 0);

        $new = $conversation->messages()
            ->where('id', '>', $sinceId)
            ->with('sender.profile')
            ->orderBy('created_at')
            ->get();

        // Mark as read any new messages from the other user
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'messages' => $new->map(fn ($m) => $this->formatMessage($m, $user))->values(),
        ]);
    }

    /**
     * Unread count for the nav badge.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $user = $request->user();

        $count = Message::query()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->whereHas('conversation', function ($q) use ($user) {
                $q->forUser($user->id);
            })
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Format a message for JSON output.
     */
    protected function formatMessage(Message $message, User $currentUser): array
    {
        $sender = $message->sender;
        $avatar = $sender->profile?->profile_photo;

        return [
            'id'         => $message->id,
            'body'       => $message->body,
            'created_at' => $message->created_at->format('g:i A'),
            'is_mine'    => $message->sender_id === $currentUser->id,
            'is_unread'  => $message->read_at === null,
            'sender' => [
                'id'         => $sender->id,
                'name'       => $sender->full_name ?? $sender->name,
                'initial'    => strtoupper(substr($sender->full_name ?? $sender->name, 0, 1)),
                'avatar_url' => $avatar ? \Storage::disk('public')->url($avatar) : null,
            ],
        ];
    }
}