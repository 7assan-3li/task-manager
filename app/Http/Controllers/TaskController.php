<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

public function index()
{

    $user = Auth::user();
    $tasks = $user->tasks();
    $tasks = Task::all()->where('user_id',$user->id);
    return response()->json($tasks,200);
}

public function store(StoreTaskRequest $request)
{
    $data = $request->validated();
    $data['user_id'] = Auth::id();
    $task = Task::create($data);

    return response()->json($task, 201);
}

public function update(UpdateTaskRequest $request, $id)
{

    $task = Task::findOrFail($id);

    $task->update($request->validated());
    return response()->json($task, 200);
}
public function show($id)
{
    $task = Task::findOrFail($id);

    return response()->json($task, 200);
}

public function destroy($id)
{
    $task = Task::findOrFail($id);
    $task->delete();
    return response()->json(null, 204);
}
public function getUser($id){
    $user = Task::findOrFail($id)->user;
    return response()->json($user, 200);
}
public function AddCategoryToTask(Request $request,$taskId){
    $task = Task::findOrFail($taskId);
    $task->categories()->attach($request->category_id);
    return response()->json('add categories successfully', 200);
}

public function getCategories($taskId){
    $categories = Task::findOrFail($taskId)->categories;
    return response()->json($categories, 200);
}



}
