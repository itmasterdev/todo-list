<?php

declare(strict_types=1);

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

beforeEach(function () {
    Sanctum::actingAs(User::factory()->create(), ['*']);
});

it('creates a task via API', function () {
    $res = postJson('/api/tasks', [
        'title' => 'From API',
        'description' => 'via test',
        'status' => TaskStatus::Pending->value,
        'priority' => TaskPriority::Medium->value,
        'due_date' => '2025-10-05',
    ]);

    $res->assertCreated()
        ->assertJsonPath('data.title', 'From API');

    assertDatabaseHas('tasks', ['title' => 'From API']);
});

it('updates a task via API', function () {
    $task = Task::factory()->create([
        'user_id' => auth()->id(),
        'status' => TaskStatus::Pending,
        'priority' => TaskPriority::Low,
    ]);

    $res = putJson("/api/tasks/{$task->id}", [
        'status' => TaskStatus::Done->value,
        'priority' => TaskPriority::High->value,
    ]);

    $res->assertOk()
        ->assertJsonPath('data.status', TaskStatus::Done->value)
        ->assertJsonPath('data.priority', TaskPriority::High->value);
});

it('deletes a task via API', function () {
    $task = Task::factory()->create(['user_id' => auth()->id()]);

    $res = deleteJson("/api/tasks/{$task->id}");

    $res->assertNoContent();
    assertDatabaseMissing('tasks', ['id' => $task->id]);
});

it('denies access to others task', function () {
    $other = Task::factory()->create();
    getJson("/api/tasks/{$other->id}")->assertForbidden();
});
