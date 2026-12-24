<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskEventNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $event,
        public string $message,
        public string $taskTitle,
        public string $url,
        public string $deduplicationKey,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'message' => $this->message,
            'task_title' => $this->taskTitle,
            'url' => $this->url,
            'deduplication_key' => $this->deduplicationKey,
        ];
    }
}
