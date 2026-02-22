<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('/auth')->group(function () {
    // Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth:sanctum');
});
Route::delete('/category/{id}', [App\Http\Controllers\CategoryController::class, 'destroy']);
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index']);
Route::post('/category', [App\Http\Controllers\CategoryController::class, 'store']);
Route::get('/category/{id}', [App\Http\Controllers\CategoryController::class, 'show']);
Route::patch('/category/{id}', [App\Http\Controllers\CategoryController::class, 'update']);

Route::post('/user', [App\Http\Controllers\UserController::class, 'store']);
Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);
Route::get('/user/{id}', [App\Http\Controllers\UserController::class, 'show']);
Route::patch('/user/{id}', [App\Http\Controllers\UserController::class, 'update']);
Route::delete('/user/{id}', [App\Http\Controllers\UserController::class, 'destroy']);

Route::post('/login', [App\Http\Controllers\UserController::class, 'login']);

Route::post('/level', [App\Http\Controllers\LevelController::class, 'store']);
Route::get('/levels', [App\Http\Controllers\LevelController::class, 'index']);
Route::get('/level/{id}', [App\Http\Controllers\LevelController::class, 'show']);
Route::patch('/level/{id}', [App\Http\Controllers\LevelController::class, 'update']);
Route::delete('/level/{id}', [App\Http\Controllers\LevelController::class, 'destroy']);
Route::get('/categories/{category_id}/levels', [App\Http\Controllers\LevelController::class, 'getByCategory']);

Route::post('/question', [App\Http\Controllers\QuestionController::class, 'store']);
Route::get('/questions', [App\Http\Controllers\QuestionController::class, 'index']);
Route::get('/question/{id}', [App\Http\Controllers\QuestionController::class, 'show']);
Route::patch('/question/{id}', [App\Http\Controllers\QuestionController::class, 'update']);
Route::delete('/question/{id}', [App\Http\Controllers\QuestionController::class, 'destroy']);
Route::post('/answer', [App\Http\Controllers\AnswerController::class, 'store']);
Route::get('/answers', [App\Http\Controllers\AnswerController::class, 'index']);
Route::get('/answer/{id}', [App\Http\Controllers\AnswerController::class, 'show']);
Route::patch('/answer/{id}', [App\Http\Controllers\AnswerController::class, 'update']);
Route::delete('/answer/{id}', [App\Http\Controllers\AnswerController::class, 'destroy']);

Route::post('/result', [App\Http\Controllers\ResultController::class, 'store']);
Route::get('/results', [App\Http\Controllers\ResultController::class, 'index']);
Route::get('/result/{id}', [App\Http\Controllers\ResultController::class, 'show']);
Route::patch('/result/{id}', [App\Http\Controllers\ResultController::class, 'update']);
Route::delete('/result/{id}', [App\Http\Controllers\ResultController::class, 'destroy']);

Route::post('/save-result', [App\Http\Controllers\ResultController::class, 'saveResult']);
Route::middleware('auth:sanctum', 'isAdmin')->group(function () {


});
