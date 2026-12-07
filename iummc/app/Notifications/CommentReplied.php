<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommentReplied extends Notification
{
    use Queueable;

    public function __construct(
        public User $actor,
        public Comment $parent,
        public Comment $reply
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'comment_replied',
            'actor_id'   => $this->actor->id,
            'actor_name' => $this->actor->full_name ?? $this->actor->name,
            'comment_id' => $this->reply->id,
            'parent_id'  => $this->parent->id,
            'reply'      => substr($this->reply->body, 0, 100),
            'message'    => ($this->actor->full_name ?? $this->actor->name) . ' replied to your comment',
            'url'        => route('profile.show', $this->actor->id),
        ];
    }
}