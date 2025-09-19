<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Task::class, 'task');
    }

    public function index()
    {
        $tasks = Task::withCount('lists')->latest()->paginate(20);
        return TaskResource::collection($tasks)->response();
    }

    public function show(Task $task)
    {
        $task->load('lists');
        return new TaskResource($task);
    }

    public function store(StoreTaskRequest $request)
    {
        // $this->authorize('create', Task::class);

        $task = Task::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'created_by'=>$request->user()->id,
        ]);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        // $this->authorize('update', $task);
        $task->update($request->only(['title','description']));
        return new TaskResource($task);
    }

    public function destroy(Request $request, Task $task)
    {
        // $this->authorize('delete', $task);
        $task->delete();
        return response()->json(['message'=>'Task deleted'], 200);
    }
}
