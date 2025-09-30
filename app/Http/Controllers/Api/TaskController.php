<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskIndexRequest;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Throwable;

class TaskController extends Controller
{

    public function __construct(private readonly TaskService $taskService) {}

    /**
     * @OA\Get(
     *   path="/api/tasks",
     *   summary="Список задач (фільтри + сортування + пагінація)",
     *   tags={"Tasks"},
     *   security={{"BearerToken":{}}},
     *   @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"pending","in_progress","done"})),
     *   @OA\Parameter(name="priority", in="query", @OA\Schema(type="string", enum={"low","medium","high"})),
     *   @OA\Parameter(name="due_from", in="query", @OA\Schema(type="string", format="date")),
     *   @OA\Parameter(name="due_to", in="query", @OA\Schema(type="string", format="date")),
     *   @OA\Parameter(name="sort", in="query", @OA\Schema(type="string", enum={"created_at","due_date","title"})),
     *   @OA\Parameter(name="direction", in="query", @OA\Schema(type="string", enum={"asc","desc"})),
     *   @OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
     *   @OA\Response(
     *     response=200,
     *     description="OK",
     *     @OA\JsonContent(
     *       type="object",
     *       @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Task")),
     *       @OA\Property(property="payload", type="object"),
     *       @OA\Property(property="links", type="object"),
     *       @OA\Property(property="meta", type="object")
     *     )
     *   ),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */

    public function index(TaskIndexRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();
        $filters = Arr::only($validated, ['status', 'priority', 'due_from', 'due_to']);
        $sortField = $validated['sort'] ?? 'created_at';
        $sortDir = $validated['direction'] ?? 'desc';

        return TaskResource::collection(
            $this->taskService->list($request->user(), $filters, [
            'field' => $sortField,
            'direction' => $sortDir,
        ]))->additional(['payload' => $request->all()]);
    }

    /**
     * @OA\Post(
     *   path="/api/tasks",
     *   summary="Створити задачу",
     *   tags={"Tasks"},
     *   security={{"BearerToken":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(ref="#/components/schemas/TaskCreate")
     *   ),
     *   @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/Task")),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/ValidationError"))
     * )
     */

    public function store(TaskStoreRequest $request): JsonResponse
    {
        $task = $this->taskService->create($request->user(), $request->validated());

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * @OA\Get(
     *   path="/api/tasks/{id}",
     *   summary="Отримати задачу",
     *   tags={"Tasks"},
     *   security={{"BearerToken":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Task")),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=404, description="Not Found")
     * )
     * @throws AuthorizationException
     */

    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);

        return new TaskResource($task);
    }

    /**
     * @OA\Put(
     *   path="/api/tasks/{id}",
     *   summary="Оновити задачу",
     *   tags={"Tasks"},
     *   security={{"BearerToken":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(@OA\JsonContent(ref="#/components/schemas/TaskUpdate")),
     *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Task")),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=404, description="Not Found"),
     *   @OA\Response(response=422, description="Validation error", @OA\JsonContent(ref="#/components/schemas/ValidationError"))
     * )
     * @throws AuthorizationException
     * @throws Throwable
     */

    public function update(TaskUpdateRequest $request, Task $task): TaskResource
    {
        $this->authorize('update', $task);
        $task = $this->taskService->update($task, $request->validated());

        return new TaskResource($task->refresh());
    }

    /**
     * @OA\Delete(
     *   path="/api/tasks/{id}",
     *   summary="Видалити задачу",
     *   tags={"Tasks"},
     *   security={{"BearerToken":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=204, description="No Content"),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=404, description="Not Found")
     * )
     * @throws AuthorizationException
     */

    public function destroy(Task $task): Response
    {
        $this->authorize('delete', $task);
        $this->taskService->delete($task);

        return response()->noContent();
    }
}
