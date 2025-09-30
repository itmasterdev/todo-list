<?php

declare(strict_types=1);

namespace Tests\Unit\Observers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class TaskObserverTest extends TestCase
{
    use RefreshDatabase;

    public function test_sets_completed_at_when_status_becomes_done(): void
    {
        $task = Task::factory()->create([
            'status'   => TaskStatus::Pending,
            'priority' => TaskPriority::Medium,
            'title'    => '  Hello   world ',
        ]);

        $this->assertNull($task->completed_at);

        $task->update(['status' => TaskStatus::Done]);

        $task->refresh();
        $this->assertNotNull($task->completed_at);
        $this->assertSame('Hello world', $task->title);
    }

    public function test_clears_completed_at_when_leaving_done(): void
    {
        $task = Task::factory()->create([
            'status'       => TaskStatus::Done,
            'priority'     => TaskPriority::Low,
            'completed_at' => now(),
        ]);

        $task->update(['status' => TaskStatus::InProgress]);

        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_sets_completed_at_on_create_if_initially_done(): void
    {
        $task = Task::factory()->create([
            'status'   => TaskStatus::Done,
            'priority' => TaskPriority::High,
        ]);

        $this->assertNotNull($task->completed_at);
    }
}
