<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use PHPUnit\Framework\TestCase;

final class TaskCastsTest extends TestCase
{
    public function test_enum_casts_work_on_set_and_get(): void
    {
        $task = new Task();

        $task->status   = 'in_progress';
        $task->priority = 'medium';

        $this->assertInstanceOf(TaskStatus::class, $task->status);
        $this->assertInstanceOf(TaskPriority::class, $task->priority);
        $this->assertSame('in_progress', $task->status->value);
        $this->assertSame('medium',      $task->priority->value);

        $task->status   = TaskStatus::Done;
        $task->priority = TaskPriority::Low;

        $this->assertSame('done', $task->status->value);
        $this->assertSame('low',  $task->priority->value);
    }
}
