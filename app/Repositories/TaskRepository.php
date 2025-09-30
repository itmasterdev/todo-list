<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

final class TaskRepository implements TaskRepositoryInterface
{
    public function paginateForUser(
        User $user,
        array $filters = [],
        array $sort = ['field' => 'created_at', 'direction' => 'desc'],
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = Task::query()
            ->where('user_id', $user->id);

        $this->applyFilters($query, $filters);
        $this->applySort($query, $sort);

        return $query->paginate($perPage)->withQueryString();
    }

    public function createForUser(User $user, array $data): Task
    {
        /** @var Task $task */
        $task = $user->tasks()->create($data);

        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $task->fill($data)->save();

        return $task->fresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function findOwnedById(User $user, int $id): ?Task
    {
        /** @var Task|null $task */
        $task = Task::query()
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return $task;
    }

    /**
     * @param Builder $query
     * @param array $filters
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['status'])) {
            $status = $filters['status'] instanceof TaskStatus
                ? $filters['status']->value
                : (string) $filters['status'];

            $query->where('status', $status);
        }

        if (!empty($filters['priority'])) {
            $priority = $filters['priority'] instanceof TaskPriority
                ? $filters['priority']->value
                : (string) $filters['priority'];

            $query->where('priority', $priority);
        }

        if (!empty($filters['due_from'])) {
            $from = Carbon::parse((string) $filters['due_from'], config('app.timezone'))->startOfDay();
            $query->whereDate('due_date', '>=', $from->toDateString());
        }

        if (!empty($filters['due_to'])) {
            $to = Carbon::parse((string) $filters['due_to'], config('app.timezone'))->endOfDay();
            $query->whereDate('due_date', '<=', $to->toDateString());
        }

        if (!empty($filters['search'])) {
            $s = trim((string) $filters['search']);
            $query->where(function (Builder $queryBuilder) use ($s) {
                $queryBuilder->where('title', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        }
    }

    /**
     * @param Builder $query
     * @param array $sort
     */
    private function applySort(Builder $query, array $sort): void
    {
        $field = $sort['field'] ?? 'created_at';
        $direction = strtolower((string) ($sort['direction'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowed = ['created_at', 'due_date', 'priority', 'status', 'title'];
        if (!in_array($field, $allowed, true)) {
            $field = 'created_at';
        }

        $query->orderBy($field, $direction);
    }
}
