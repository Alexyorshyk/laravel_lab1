<?php
namespace App\Http\Controllers;

use App\Events\TaskCreated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TaskResource::collection(Task::with(['project','author','assignee'])->paginate(10));
    }

    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = Task::create($request->validated());
        TaskCreated::dispatch($task);
        return new TaskResource($task->load(['project','author','assignee']));
    }

    public function show(Request $request, Task $task): TaskResource
    {
        $relations = ['project','author','assignee'];
        if (in_array('comments', explode(',', (string) $request->query('include')))) {
            $relations[] = 'comments.user';
        }
        return new TaskResource($task->load($relations));
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());
        return new TaskResource($task->fresh()->load(['project','author','assignee']));
    }

    public function destroy(Task $task): Response
    {
        $task->delete();
        return response()->noContent();
    }
}
