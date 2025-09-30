<?php

declare(strict_types=1);

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

beforeEach(function () {
    actingAs(User::factory()->create());
});

it('stores task via web form', function () {
    $res = post('/tasks', [
        'title' => 'From Web',
        'description' => 'demo',
        'status' => TaskStatus::Pending->value,
        'priority' => TaskPriority::Medium->value,
        'due_date' => '2025-10-05',
    ]);

    $res->assertRedirect(route('tasks.index'));
    assertDatabaseHas('tasks', ['title' => 'From Web']);
});

it('updates task via web form', function () {
    $task = Task::factory()->create(['user_id' => auth()->id()]);

    $res = put("/tasks/{$task->id}", [
        'title' => 'Edited',
        'status' => TaskStatus::InProgress->value,
    ]);

    $res->assertRedirect(route('tasks.index'));
    assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Edited']);
});

it('deletes task via web form', function () {
    $task = Task::factory()->create(['user_id' => auth()->id()]);

    $res = delete("/tasks/{$task->id}");

    $res->assertRedirect(route('tasks.index'));
    assertDatabaseMissing('tasks', ['id' => $task->id]);
});
