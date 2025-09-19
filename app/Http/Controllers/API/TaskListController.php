<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListRequest;
use App\Http\Requests\UpdateListRequest;
use App\Http\Resources\TaskListResource;
use App\Models\TaskList;
use Illuminate\Http\Request;

class TaskListController extends Controller
{
    public function __construct()
    {}

    public function index(Request $request)
    {
        // Return lists of authenticated user only (optionally filter by task_id)
        $query = TaskList::where('user_id', $request->user()->id);

        if ($request->has('task_id')) {
            $query->where('task_id', $request->task_id);
        }

        $lists = $query->latest()->get();
        return TaskListResource::collection($lists);
    }

    public function store(StoreListRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $list = TaskList::create($data);
        return new TaskListResource($list);
    }

    public function show(TaskList $list)
    {
        // $this->authorize('view', $list);
        return new TaskListResource($list);
    }

    public function update(UpdateListRequest $request, TaskList $list)
    {
        // $this->authorize('update', $list);
        $list->update($request->only(['title','notes','completed']));
        return new TaskListResource($list);
    }

    public function destroy(Request $request, TaskList $list)
    {
        // $this->authorize('delete', $list);
        $list->delete();
        return response()->json(['message'=>'List deleted']);
    }
}
