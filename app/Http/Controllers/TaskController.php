<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => config('response.message.task_list'),
            'data' => Task::paginate(5)
        ], config('response.status.ok'));
    }

    public function show($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'message' => config('response.message.task_not_found')
            ], config('response.status.not_found'));
        }

        return response()->json([
            'message' => config('response.message.task_detail'),
            'data' => $task
        ], config('response.status.ok'));
    }

    public function store(TaskRequest $request)
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'user_id' => 1
        ]);

        return response()->json([
            'message' => config('response.message.task_created'),
            'data' => $task
        ], config('response.status.created'));
    }

    public function update(TaskRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'message' => config('response.message.task_not_found')
            ], config('response.status.not_found'));
        }

        $task->update($request->validated());

        return response()->json([
            'message' => config('response.message.task_updated'),
            'data' => $task
        ], config('response.status.ok'));
    }

    public function destroy($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'message' => config('response.message.task_not_found')
            ], config('response.status.not_found'));
        }

        $task->delete();

        return response()->json([
            'message' => config('response.message.task_deleted')
        ], config('response.status.ok'));
    }
}
