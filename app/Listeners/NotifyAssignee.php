<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;
        if ($task->assigned_to === null) {
            return;
        }

        $assignee = $task->assignee;
        Log::info('Task assigned notification (simulated)', [
            'task_id' => $task->id,
            'title' => $task->title,
            'assignee_id' => $task->assigned_to,
            'assignee_name' => $assignee?->name,
            'assignee_email' => $assignee?->email,
        ]);
    }
}
