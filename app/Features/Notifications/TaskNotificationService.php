<?php

namespace App\Features\Notifications;

use App\Models\BiddingPost;
use App\Models\User;
use App\Notifications\TaskEventNotification;

class TaskNotificationService
{
    public function newTaskAvailable(BiddingPost $task): void
    {
        $key = 'task:'.$task->id.':opened';

        User::query()->where('account_type', 'provider')->chunkById(100, function ($providers) use ($task, $key) {
            foreach ($providers as $provider) {
                $alreadyNotified = $provider->notifications()
                    ->where('type', TaskEventNotification::class)
                    ->where('data->deduplication_key', $key)
                    ->exists();

                if (! $alreadyNotified) {
                    $provider->notify(new TaskEventNotification(
                        'task_opened', 'A new task is available', $task->title,
                        route('provider.tasks.show', $task->id), $key
                    ));
                }
            }
        });
    }
}
