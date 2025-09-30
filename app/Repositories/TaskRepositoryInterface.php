<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaskRepositoryInterface
{
    /**
     * Paginate tasks belonging to the given user.
     *
     * @param User $user
     * @param array{
     *     status?: string|\App\Enums\TaskStatus,
     *     priority?: string|\App\Enums\TaskPriority,
     *     due_from?: string,
     *     due_to?: string,
     *     search?: string
     * } $filters  Optional filters: status, priority, due_date range, search term.
     * @param array{field: string, direction: string} $sort  Sorting options (defaults: created_at, desc).
     * @param int $perPage  Items per page (default: 10).
     *
     * @return LengthAwarePaginator<Task>
     */
    public function paginateForUser(
        User $user,
        array $filters = [],
        array $sort = ['field' => 'created_at', 'direction' => 'desc'],
        int $perPage = 10
    ): LengthAwarePaginator;

    /**
     * Create a new task for the given user.
     *
     * @param User $user
     * @param array<string, mixed> $data  Validated task data.
     *
     * @return Task
     */
    public function createForUser(User $user, array $data): Task;

    /**
     * Update the given task with new data.
     *
     * @param Task $task
     * @param array<string, mixed> $data  Updated task data.
     *
     * @return Task
     */
    public function update(Task $task, array $data): Task;

    /**
     * Delete the given task.
     *
     * @param Task $task
     *
     * @return void
     */
    public function delete(Task $task): void;

    /**
     * Find a task by ID that belongs to the given user.
     *
     * @param User $user
     * @param int $id
     *
     * @return Task|null
     */
    public function findOwnedById(User $user, int $id): ?Task;
}
