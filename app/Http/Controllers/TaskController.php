<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $task = Task::where('user_id',$userId)->get();
        return response()->json(['tasks' => $task]);
    }
    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $task = Task::create($data);
        return response()->json([
            'message' => 'Successfully created task',
            'task' =>$task,
        ]);
    }
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->where('id', $id)->first();
        if(!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $task->update($data);
        return response()->json([
            'message' => 'Successfully updated task',
            'task' => $task,
        ]);
    }
    public function destroy($id)
    {
        $userId = auth()->id();
        $task = Task::where('id', $id)->where('user_id',$userId)->first();
        if(!$task)
        {
            return response()->json(['message' => 'Task not found'], 404);
        }
        $task->delete();
        return response()->json([
            'message' => 'Successfully deleted task',
        ]);
    }
}
