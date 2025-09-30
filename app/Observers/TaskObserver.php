<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\TaskStatus;
use App\Models\Task;
use BackedEnum;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class TaskObserver
{
    public function creating(Task $task): void
    {
        $this->normalize($task);
        $this->syncCompletedAt($task, isNew: true);
    }

    public function updating(Task $task): void
    {
        $this->normalize($task);
        $this->syncCompletedAt($task, isNew: false);
    }

    public function updated(Task $task): void
    {
        $fields = ['title', 'description', 'status', 'priority', 'due_date', 'completed_at'];

        $changes = [];
        foreach ($fields as $field) {
            if (! $task->wasChanged($field)) {
                continue;
            }

            $from = $task->getOriginal($field);
            $to = $task->getAttribute($field);

            $from = $this->normalizeValue($from);
            $to = $this->normalizeValue($to);

            $changes[$field] = ['from' => $from, 'to' => $to];
        }

        if ($changes !== []) {
            Log::channel('audit')->info('Task updated', [
                'task_id' => $task->id,
                'user_id' => $task->user_id,
                'changes' => $changes,
            ]);
        }
    }

    private function normalize(Task $task): void
    {
        if ($task->title !== null) {
            $task->title = (string) Str::of($task->title)->squish()->trim()->limit(255, '');
        }
    }

    private function syncCompletedAt(Task $task, bool $isNew): void
    {
        $current = $task->status instanceof TaskStatus
            ? $task->status
            : TaskStatus::from((string) $task->status);

        $originalRaw = $task->getOriginal('status');
        $original = $originalRaw instanceof TaskStatus
            ? $originalRaw->value
            : (string) $originalRaw;

        $wasDone = $original === TaskStatus::Done->value;
        $nowDone = $current === TaskStatus::Done;

        if ($nowDone && ! $wasDone) {
            $task->completed_at = now();
        } elseif (! $nowDone && $wasDone) {
            $task->completed_at = null;
        } elseif ($isNew && $nowDone && $task->completed_at === null) {
            $task->completed_at = now();
        }
    }

    private function normalizeValue(mixed $value): mixed
    {
        if ($value instanceof BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        return $value;
    }
}
