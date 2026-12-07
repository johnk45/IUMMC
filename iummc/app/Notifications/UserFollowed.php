<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserFollowed extends Notification
{
    use Queueable;

    public function __construct(public User $actor) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'user_followed',
            'actor_id'   => $this->actor->id,
            'actor_name' => $this->actor->full_name ?? $this->actor->name,
            'message'    => ($this->actor->full_name ?? $this->actor->name) . ' started following you',
            'url'        => route('profile.show', $this->actor->id),
        ];
    }
}