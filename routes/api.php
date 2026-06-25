<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// http://localhost/api/hello にGETリクエストが来たときの処理
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello, API!'
    ]);
});/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


