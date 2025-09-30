<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskIndexRequest;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
        $this->middleware(['auth']);
    }

    public function index(TaskIndexRequest $request): View
    {
        $validated = $request->validated();
        $filters = Arr::only($validated, ['status', 'priority', 'due_from', 'due_to']);
        $sortField = $validated['sort'] ?? 'created_at';
        $sortDir = $validated['direction'] ?? 'desc';
        $tasks = $this->taskService->list(
            $request->user(),
            $filters,
            [
                'field' => $sortField,
                'direction' => $sortDir,
            ]
        );

        return view('tasks.index', [
            'tasks'   => $tasks,
            'filters' => $filters,
            'sort'    => ['field' => $sortField, 'direction' => $sortDir],
            'enums'   => [
                'statuses'   => TaskStatus::cases(),
                'priorities' => TaskPriority::cases(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', [
            'enums' => [
                'statuses'   => TaskStatus::cases(),
                'priorities' => TaskPriority::cases(),
            ],
        ]);
    }

    public function store(TaskStoreRequest $request): RedirectResponse
    {
        $this->taskService->create($request->user(), $request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('tasks.show',compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', [
            'task'  => $task,
            'enums' => [
                'statuses'   => TaskStatus::cases(),
                'priorities' => TaskPriority::cases(),
            ],
        ]);
    }

    public function update(TaskUpdateRequest $request, Task $task): RedirectResponse
    {
        $this->taskService->update($task, $request->validated());

        return redirect()->route('tasks.index')->with('success','Task updated');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete',$task);
        $this->taskService->delete($task);

        return redirect()->route('tasks.index')->with('success','Task deleted');
    }
}
