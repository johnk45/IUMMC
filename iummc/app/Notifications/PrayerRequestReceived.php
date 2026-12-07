<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PrayerRequestReceived extends Notification
{
    use Queueable;

    public function __construct(
        public User $actor,
        public string $request
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $name = $this->actor->full_name ?? $this->actor->name;

        return [
            'type' => 'prayer_request_received',
            'actor_id' => $this->actor->id,
            'actor_name' => $name,
            'message' => "{$name} sent you a prayer request",
            'prayer_request' => $this->request,
            'url' => route('profile.show', $this->actor),
        ];
    }
}
