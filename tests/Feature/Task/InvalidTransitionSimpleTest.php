<?php

declare(strict_types=1);

namespace Tests\Feature\Task;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class InvalidTransitionSimpleTest extends TestCase
{
    use RefreshDatabase;

    public function test_from_done_back_is_422(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $task = Task::factory()->create([
            'status'   => TaskStatus::Done,
            'priority' => TaskPriority::Medium,
        ]);

        $this->putJson("/api/tasks/{$task->id}", [
            'status' => TaskStatus::Pending->value,
        ])->assertStatus(422)->assertJson(['message' => 'Из DONE нельзя возвращаться назад.']);
    }
}
