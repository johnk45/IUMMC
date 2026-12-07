<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Full notifications page.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $tab = $request->query('tab', 'all');

        $query = $user->notifications();

        if ($tab === 'unread') {
            $query = $user->unreadNotifications();
        }

        $notifications = $query->paginate(20);

        return view('notifications.index', [
            'notifications' => $notifications,
            'tab'           => $tab,
        ]);
    }

    /**
     * JSON: recent notifications for the dropdown.
     */
    public function dropdown(Request $request): JsonResponse
    {
        $user = $request->user();

        $items = $user->notifications()
            ->take(10)
            ->get()
            ->map(fn ($n) => $this->formatNotification($n));

        return response()->json([
            'items'         => $items,
            'unread_count'  => $user->unreadNotifications()->count(),
        ]);
    }

    /**
     * JSON: unread count for the bell badge.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->first();

        if (! $notification) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Shape a notification for JSON output.
     */
    protected function formatNotification($notification): array
    {
        $data = $notification->data;

        return [
            'id'         => $notification->id,
            'type'       => $data['type'] ?? 'unknown',
            'message'    => $data['message'] ?? 'New notification',
            'actor_id'   => $data['actor_id'] ?? null,
            'actor_name' => $data['actor_name'] ?? 'Someone',
            'prayer_request' => $data['prayer_request'] ?? null,
            'url'        => $data['url'] ?? '#',
            'is_read'    => $notification->read_at !== null,
            'created_at' => $notification->created_at->diffForHumans(),
        ];
    }
}