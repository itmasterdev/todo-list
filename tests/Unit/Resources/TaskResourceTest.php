<?php

declare(strict_types=1);

namespace Tests\Unit\Resources;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

final class TaskResourceTest extends TestCase
{
    public function test_resource_shapes_fields_properly(): void
    {
        $task = new Task();
        $task->id          = 123;
        $task->title       = 'Test';
        $task->description = null;
        $task->status      = TaskStatus::Pending;
        $task->priority    = TaskPriority::High;
        $task->due_date    = Carbon::parse('2025-10-05');
        $task->created_at  = Carbon::parse('2025-10-01T12:00:00Z');
        $task->updated_at  = Carbon::parse('2025-10-01T12:00:00Z');

        $arr = (new TaskResource($task))->toArray(new Request());

        $this->assertSame(123, $arr['id']);
        $this->assertSame('Test', $arr['title']);
        $this->assertArrayHasKey('description', $arr);

        $this->assertSame('pending', $arr['status']);
        $this->assertSame('Чернетка', $arr['status_label']);

        $this->assertSame('high', $arr['priority']);
        $this->assertSame('Високий', $arr['priority_label']);

        $this->assertSame('2025-10-05', $arr['due_date']);
        $this->assertNotEmpty($arr['created_at']);
        $this->assertNotEmpty($arr['updated_at']);
    }
}
