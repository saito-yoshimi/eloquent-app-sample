<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//一覧表示
Route::get('/posts', [PostController::class, 'index']);
//新規作成フォーム表示
Route::get('/posts/create', [PostController::class, 'create']);
//新規データ保存
Route::post('/posts', [PostController::class, 'store']);
//編集フォーム表示
Route::get('/posts/{id}/edit', [PostController::class, 'edit']);
//更新
Route::put('/posts/{id}', [PostController::class, 'update']);
//削除
Route::delete('/posts/{id}', [PostController::class, 'delete']);