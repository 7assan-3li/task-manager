<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/tasks', [TaskController::class, 'index'])->middleware('auth:sanctum');

Route::post('/tasks', [TaskController::class, 'store'])->middleware('auth:sanctum');

// Route::get('/tasks/{id}',[TaskController::class,'show']);

// Route::put('/tasks/{id}',[TaskController::class,'update']);

// Route::delete('/tasks/{id}',[TaskController::class,'destroy']);

//this is shortcut for all 5 main routes

//tasks routes
// Route::apiResource('tasks', TaskController::class)->middleware('auth:sanctum');
Route::get('tasks/{id}/user', [TaskController::class, 'getUser']);
Route::post('tasks/{id}/category', [TaskController::class, 'AddCategoryToTask'])->middleware('auth:sanctum');
Route::get('tasks/{id}/category', [TaskController::class, 'getCategories']);


//profile routes
Route::apiResource('profiles', ProfileController::class);


//user routes
Route::get('user/{id}/profile', [UserController::class, 'getProfile']);
Route::get('user/{id}/tasks', [UserController::class, 'getTasks']);

Route::get('category/{id}/tasks', [CategoryController::class, 'getTasks']);
Route::get('categories', [CategoryController::class, 'index']);
Route::post('categories', [CategoryController::class, 'store']);

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
