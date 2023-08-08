<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ApiPostController;
use App\Http\Controllers\ApiTagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// v1 of api
Route::prefix('v1')->as('api.v1.')->group(function () {

    Route::get('/pages/{page}', [App\Http\Controllers\api\v1\PagesController::class, 'show'])->name('page');

    Route::post('/login', [App\Http\Controllers\AuthController::class, 'apiLogin'])->name('login');
    Route::post('/register', [App\Http\Controllers\Auth\AuthController::class, 'apiRegister'])->name('register');
    Route::post('/reset-password', [App\Http\Controllers\AuthController::class, 'apiResetPassword'])->name('reset.password');
    Route::post('/change-password', [App\Http\Controllers\AuthController::class, 'apiChangePassword'])->name('reset.password');

    Route::middleware('auth:api')->group(function () {   });

    Route::get('/tags' , [ApiTagController::class , 'index']);

    Route::get('/posts' , [ApiPostController::class , 'index']);
    Route::get('/posts/view/{post}' , [ApiPostController::class , 'addView']);

    Route::get("/{post:slug}" , [ApiPostController::class , 'show'])->missing([PageController::class , 'showMissingApi']);

});
