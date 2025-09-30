<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TaskStatus;
use App\Exceptions\DueDateInPastException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final readonly class TaskService
{
    public function __construct(private TaskRepositoryInterface $repo)
    {
    }

    public function list(
        User $user,
        array $filters = [],
        array $sort = ['field' => 'created_at', 'direction' => 'desc'],
        int $perPage = 10
    ): LengthAwarePaginator {
        return $this->repo->paginateForUser($user, $filters, $sort, $perPage);
    }

    public function create(User $user, array $data): Task
    {
        return DB::transaction(function () use ($user, $data) {
            $this->assertDueDateNotPast($data);

            return $this->repo->createForUser($user, $data);
        });
    }

    /**
     * @param Task $task
     * @param array $data
     * @return Task
     * @throws \Throwable
     */
    public function update(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            if (array_key_exists('status', $data)) {
                $current = $task->status instanceof TaskStatus ? $task->status : TaskStatus::from($task->status);
                $next = $data['status'] instanceof TaskStatus ? $data['status'] : TaskStatus::from((string)$data['status']);

                if ($current === TaskStatus::Done && $next !== TaskStatus::Done) {
                    throw new InvalidStatusTransitionException('Из DONE нельзя возвращаться назад.');
                }
            }

            $this->assertDueDateNotPast($data);
            $task = $this->repo->update($task, $data);

            return $task->fresh();
        });
    }

    /**
     * @param array<string,mixed> $data
     */
    private function assertDueDateNotPast(array $data): void
    {
        if (!array_key_exists('due_date', $data) || $data['due_date'] === null || $data['due_date'] === '') {
            return;
        }

        $due = Carbon::parse((string)$data['due_date'], config('app.timezone'))->startOfDay();
        $today = Carbon::now(config('app.timezone'))->startOfDay();

        if ($due->lt($today)) {
            throw new DueDateInPastException();
        }
    }

    public function delete(Task $task): void
    {
        $this->repo->delete($task);
    }
}
