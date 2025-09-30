<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\TaskStatus;
use App\Exceptions\DueDateInPastException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    private TaskService $service;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = $this->app->make(TaskService::class);
        $this->user = User::factory()->create();
    }

    public function test_it_can_create_task(): void
    {
        $task = $this->service->create($this->user, [
            'title' => 'Test Task',
            'status' => TaskStatus::Pending->value,
            'due_date' => Carbon::tomorrow()->toDateString(),
        ]);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Test Task',
        ]);
    }

    public function test_it_throws_exception_if_due_date_in_past(): void
    {
        $this->expectException(DueDateInPastException::class);

        $this->service->create($this->user, [
            'title' => 'Expired',
            'status' => TaskStatus::Pending->value,
            'due_date' => Carbon::yesterday()->toDateString(),
        ]);
    }

    public function test_it_can_update_task(): void
    {
        $task = $this->service->create($this->user, [
            'title' => 'Initial',
            'status' => TaskStatus::Pending->value,
            'due_date' => Carbon::tomorrow()->toDateString(),
        ]);

        $updated = $this->service->update($task, [
            'title' => 'Updated',
            'status' => TaskStatus::InProgress->value,
        ]);

        $this->assertSame('Updated', $updated->title);
        $this->assertSame(TaskStatus::InProgress->value, $updated->status);
    }

    public function test_it_cannot_revert_from_done_to_other_status(): void
    {
        $task = $this->service->create($this->user, [
            'title' => 'Final',
            'status' => TaskStatus::Done->value,
            'due_date' => Carbon::tomorrow()->toDateString(),
        ]);

        $this->expectException(InvalidStatusTransitionException::class);

        $this->service->update($task, [
            'status' => TaskStatus::Pending->value,
        ]);
    }

    public function test_it_can_delete_task(): void
    {
        $task = $this->service->create($this->user, [
            'title' => 'Delete me',
            'status' => TaskStatus::Pending->value,
            'due_date' => Carbon::tomorrow()->toDateString(),
        ]);

        $this->service->delete($task);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
