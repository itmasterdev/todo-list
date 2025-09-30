<?php

declare(strict_types=1);

namespace Tests\Feature\Repositories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EloquentTaskRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginate_with_filters_and_sort(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->create(['status' => TaskStatus::Pending, 'priority' => TaskPriority::Low,    'title' => 'AAA', 'due_date' => now()->addDays(5)]);
        Task::factory()->for($user)->create(['status' => TaskStatus::Done,    'priority' => TaskPriority::High,   'title' => 'ZZZ', 'due_date' => now()->addDays(1)]);
        Task::factory()->create();

        $repo = new TaskRepository();

        $page = $repo->paginateForUser(
            $user,
            filters: ['status' => TaskStatus::Pending->value],
            sort: ['field' => 'title', 'direction' => 'asc'],
            perPage: 50
        );

        $this->assertCount(1, $page->items());
        $this->assertSame('AAA', $page->items()[0]->title);
    }

    public function test_find_owned_by_id_returns_null_for_foreign(): void
    {
        $u1 = User::factory()->create();
        $u2 = User::factory()->create();
        $task = Task::factory()->for($u2)->create();

        $repo = new TaskRepository();

        $this->assertNull($repo->findOwnedById($u1, $task->id));
        $this->assertNotNull($repo->findOwnedById($u2, $task->id));
    }
}
