<?php

declare(strict_types=1);

namespace Tests\Feature\Observers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Psr\Log\AbstractLogger;
use Tests\TestCase;

final class TaskObserverAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_writes_audit_log_on_update(): void
    {
        Log::swap(new class extends AbstractLogger {
            public array $records = [];
            public function log($level, $message, array $context = []): void
            {
                $this->records[] = compact('level','message','context');
            }
        });

        /** @var AbstractLogger $logger */
        $logger = Log::getLogger();

        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'title'    => '  Hello   world ',
            'status'   => TaskStatus::Pending,
            'priority' => TaskPriority::Medium,
        ]);

        $task->update(['status' => TaskStatus::Done]);

        $rec = collect($logger->records)->last();
        $this->assertSame('info', $rec['level']);
        $this->assertSame('Task updated', $rec['message']);
        $this->assertSame($task->id, $rec['context']['task_id']);
        $this->assertSame('pending', $rec['context']['changes']['status']['from']);
        $this->assertSame('done',     $rec['context']['changes']['status']['to']);
        $this->assertArrayHasKey('completed_at', $rec['context']['changes']);
    }
}
